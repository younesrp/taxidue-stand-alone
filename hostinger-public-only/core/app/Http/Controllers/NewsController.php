<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class NewsController extends Controller
{
    private function newsPublicDirectory(): string
    {
        return public_path('storage/news');
    }

    private function storeNewsFile($file, string $imageName): bool
    {
        $targetDir = $this->newsPublicDirectory();
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0755, true);
        }

        return $file->move($targetDir, $imageName) !== false;
    }

    private function storeNewsBinary(string $imageName, string $decodedImage): bool
    {
        $targetDir = $this->newsPublicDirectory();
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0755, true);
        }

        return file_put_contents($targetDir . DIRECTORY_SEPARATOR . $imageName, $decodedImage) !== false;
    }

    private function deleteNewsImage(?string $imageName): void
    {
        if (!$imageName) {
            return;
        }

        $publicPath = $this->newsPublicDirectory() . DIRECTORY_SEPARATOR . $imageName;
        if (file_exists($publicPath)) {
            @unlink($publicPath);
        }

        // Compatibilite avec les images historisees dans le disk public Laravel.
        Storage::disk('public')->delete('news/' . $imageName);
    }

    public function index()
    {
        $news = News::orderBy('created_at', 'desc')->get();
        return view('admin.news.index', compact('news'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'image' => 'nullable|image|max:10240',
            'cropped_image' => 'nullable|string',
            'active' => 'boolean',
        ]);

        if ($request->cropped_image) {
            try {
                $image = $request->cropped_image;
                \Log::info('Processing cropped image, length: ' . strlen($image));
                \Log::info('Image prefix: ' . substr($image, 0, 50));
                
                // Vérifier le format base64
                if (!str_starts_with($image, 'data:image/jpeg;base64,')) {
                    \Log::error('Invalid base64 format for cropped image');
                    return redirect()->back()->withErrors(['image' => 'Format d\'image invalide']);
                }
                
                $image = str_replace('data:image/jpeg;base64,', '', $image);
                $image = str_replace(' ', '+', $image);
                
                // Vérifier que le base64 est valide
                $decodedImage = base64_decode($image);
                if ($decodedImage === false) {
                    \Log::error('Failed to decode base64 image');
                    return redirect()->back()->withErrors(['image' => 'Erreur lors du décodage de l\'image']);
                }
                
                \Log::info('Base64 decoded successfully, size: ' . strlen($decodedImage));
                
                // Sauvegarder dans storage/app/public/news/
                $imageName = 'news_' . uniqid() . '.jpg';
                $result = $this->storeNewsBinary($imageName, $decodedImage);
                
                if (!$result) {
                    \Log::error('Failed to save image to storage directory');
                    return redirect()->back()->withErrors(['image' => 'Erreur lors de la sauvegarde de l\'image']);
                }
                
                \Log::info('Image saved successfully to storage: ' . $imageName);
                $validated['image'] = $imageName;
                unset($validated['cropped_image']);
                
            } catch (\Exception $e) {
                \Log::error('Error processing cropped image: ' . $e->getMessage());
                return redirect()->back()->withErrors(['image' => 'Erreur lors du traitement de l\'image: ' . $e->getMessage()]);
            }
        } elseif ($request->hasFile('image')) {
            try {
                $file = $request->file('image');
                \Log::info('Processing uploaded file: ' . $file->getClientOriginalName());
                \Log::info('File size: ' . $file->getSize());
                
                // Sauvegarder dans storage/app/public/news/
                $imageName = 'news_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $stored = $this->storeNewsFile($file, $imageName);
                if (!$stored) {
                    \Log::error('storeAs returned false while uploading image');
                    return redirect()->back()->withErrors(['image' => 'Erreur lors de la sauvegarde de l\'image']);
                }
                
                \Log::info('File uploaded successfully to storage: ' . $imageName);
                $validated['image'] = $imageName;
                
            } catch (\Exception $e) {
                \Log::error('Error uploading file: ' . $e->getMessage());
                return redirect()->back()->withErrors(['image' => 'Erreur lors de l\'upload du fichier: ' . $e->getMessage()]);
            }
        }

        News::create($validated);

        return redirect()->back()->with('success', 'Actualité ajoutée avec succès');
    }

    public function update(Request $request, $id)
    {
        $news = News::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'image' => 'nullable|image|max:10240',
            'cropped_image' => 'nullable|string',
            'active' => 'boolean',
        ]);

        if ($request->cropped_image) {
            // Supprimer l'ancienne image si elle existe
            $this->deleteNewsImage($news->image);
            
            $image = $request->cropped_image;
            $image = str_replace('data:image/jpeg;base64,', '', $image);
            $image = str_replace(' ', '+', $image);
            $decodedImage = base64_decode($image);
            
            // Sauvegarder dans storage/app/public/news/
            $imageName = 'news_' . uniqid() . '.jpg';
            $stored = $this->storeNewsBinary($imageName, $decodedImage);
            if (!$stored) {
                return redirect()->back()->withErrors(['image' => 'Erreur lors de la sauvegarde de l\'image']);
            }
            
            $validated['image'] = $imageName;
            unset($validated['cropped_image']);
        } elseif ($request->hasFile('image')) {
            // Supprimer l'ancienne image si elle existe
            $this->deleteNewsImage($news->image);
            
            $file = $request->file('image');
            $imageName = 'news_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $stored = $this->storeNewsFile($file, $imageName);
            if (!$stored) {
                return redirect()->back()->withErrors(['image' => 'Erreur lors de la sauvegarde de l\'image']);
            }
            
            $validated['image'] = $imageName;
        }

        $news->update($validated);

        return redirect()->back()->with('success', 'Actualité modifiée avec succès');
    }

    public function destroy($id)
    {
        $news = News::findOrFail($id);

        $this->deleteNewsImage($news->image);
        
        $news->delete();

        return redirect()->back()->with('success', 'Actualité supprimée avec succès');
    }
}
