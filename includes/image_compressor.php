<?php
class ImageCompressor {
    
    private $maxWidth = 1920;
    private $maxHeight = 1080;
    private $quality = 75;
    private $allowedTypes = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    
    public function __construct($maxWidth = 1920, $maxHeight = 1080, $quality = 75) {
        $this->maxWidth = $maxWidth;
        $this->maxHeight = $maxHeight;
        $this->quality = $quality;
    }
    
    /**
     * Compresse et redimensionne une image
     */
    public function compressImage($sourcePath, $destinationPath, $customQuality = null) {
        try {
            // Vérifier si le fichier source existe
            if (!file_exists($sourcePath)) {
                throw new Exception("Fichier source introuvable: " . $sourcePath);
            }
            
            // Obtenir les informations de l'image
            $imageInfo = getimagesize($sourcePath);
            if (!$imageInfo) {
                throw new Exception("Fichier image invalide");
            }
            
            $originalWidth = $imageInfo[0];
            $originalHeight = $imageInfo[1];
            $imageType = $imageInfo[2];
            
            // Créer l'image source selon le type
            $sourceImage = $this->createImageFromType($sourcePath, $imageType);
            if (!$sourceImage) {
                throw new Exception("Impossible de créer l'image source");
            }
            
            // Calculer les nouvelles dimensions
            $newDimensions = $this->calculateNewDimensions($originalWidth, $originalHeight);
            
            // Créer l'image de destination
            $destinationImage = imagecreatetruecolor($newDimensions['width'], $newDimensions['height']);
            
            // Préserver la transparence pour PNG et GIF
            if ($imageType == IMAGETYPE_PNG || $imageType == IMAGETYPE_GIF) {
                imagealphablending($destinationImage, false);
                imagesavealpha($destinationImage, true);
                $transparent = imagecolorallocatealpha($destinationImage, 255, 255, 255, 127);
                imagefill($destinationImage, 0, 0, $transparent);
            }
            
            // Redimensionner l'image
            imagecopyresampled(
                $destinationImage, $sourceImage,
                0, 0, 0, 0,
                $newDimensions['width'], $newDimensions['height'],
                $originalWidth, $originalHeight
            );
            
            // Sauvegarder l'image compressée
            $quality = $customQuality ?? $this->quality;
            $success = $this->saveImageByType($destinationImage, $destinationPath, $imageType, $quality);
            
            // Libérer la mémoire
            imagedestroy($sourceImage);
            imagedestroy($destinationImage);
            
            if ($success) {
                // Calculer la réduction de taille
                $originalSize = filesize($sourcePath);
                $compressedSize = filesize($destinationPath);
                $reduction = round((($originalSize - $compressedSize) / $originalSize) * 100, 1);
                
                return [
                    'success' => true,
                    'original_size' => $originalSize,
                    'compressed_size' => $compressedSize,
                    'reduction_percent' => $reduction,
                    'new_dimensions' => $newDimensions
                ];
            } else {
                throw new Exception("Erreur lors de la sauvegarde");
            }
            
        } catch (Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }
    
    /**
     * Compresse plusieurs images d'un dossier
     */
    public function compressFolder($sourceFolder, $destinationFolder, $deleteOriginals = false) {
        $results = [];
        
        if (!is_dir($sourceFolder)) {
            return ['success' => false, 'error' => 'Dossier source introuvable'];
        }
        
        // Créer le dossier de destination s'il n'existe pas
        if (!is_dir($destinationFolder)) {
            mkdir($destinationFolder, 0755, true);
        }
        
        $files = glob($sourceFolder . '/*.{jpg,jpeg,png,gif,webp}', GLOB_BRACE);
        
        foreach ($files as $file) {
            $filename = basename($file);
            $destinationPath = $destinationFolder . '/' . $filename;
            
            $result = $this->compressImage($file, $destinationPath);
            $result['filename'] = $filename;
            $results[] = $result;
            
            // Supprimer l'original si demandé et compression réussie
            if ($deleteOriginals && $result['success']) {
                unlink($file);
            }
        }
        
        return $results;
    }
    
    /**
     * Crée une image selon son type
     */
    private function createImageFromType($path, $type) {
        switch ($type) {
            case IMAGETYPE_JPEG:
                return imagecreatefromjpeg($path);
            case IMAGETYPE_PNG:
                return imagecreatefrompng($path);
            case IMAGETYPE_GIF:
                return imagecreatefromgif($path);
            case IMAGETYPE_WEBP:
                return imagecreatefromwebp($path);
            default:
                return false;
        }
    }
    
    /**
     * Sauvegarde une image selon son type
     */
    private function saveImageByType($image, $path, $type, $quality) {
        switch ($type) {
            case IMAGETYPE_JPEG:
                return imagejpeg($image, $path, $quality);
            case IMAGETYPE_PNG:
                // PNG quality: 0-9 (0 = pas de compression, 9 = compression max)
                $pngQuality = round((100 - $quality) / 10);
                return imagepng($image, $path, $pngQuality);
            case IMAGETYPE_GIF:
                return imagegif($image, $path);
            case IMAGETYPE_WEBP:
                return imagewebp($image, $path, $quality);
            default:
                return false;
        }
    }
    
    /**
     * Calcule les nouvelles dimensions en gardant les proportions
     */
    private function calculateNewDimensions($originalWidth, $originalHeight) {
        $ratio = min($this->maxWidth / $originalWidth, $this->maxHeight / $originalHeight);
        
        // Si l'image est déjà plus petite, on garde les dimensions originales
        if ($ratio >= 1) {
            return [
                'width' => $originalWidth,
                'height' => $originalHeight
            ];
        }
        
        return [
            'width' => round($originalWidth * $ratio),
            'height' => round($originalHeight * $ratio)
        ];
    }
    
    /**
     * Convertit une image en WebP
     */
    public function convertToWebP($sourcePath, $destinationPath = null, $quality = 80) {
        if (!$destinationPath) {
            $pathInfo = pathinfo($sourcePath);
            $destinationPath = $pathInfo['dirname'] . '/' . $pathInfo['filename'] . '.webp';
        }
        
        $imageInfo = getimagesize($sourcePath);
        if (!$imageInfo) {
            return ['success' => false, 'error' => 'Fichier image invalide'];
        }
        
        $sourceImage = $this->createImageFromType($sourcePath, $imageInfo[2]);
        if (!$sourceImage) {
            return ['success' => false, 'error' => 'Impossible de lire l\'image'];
        }
        
        $success = imagewebp($sourceImage, $destinationPath, $quality);
        imagedestroy($sourceImage);
        
        if ($success) {
            $originalSize = filesize($sourcePath);
            $webpSize = filesize($destinationPath);
            $reduction = round((($originalSize - $webpSize) / $originalSize) * 100, 1);
            
            return [
                'success' => true,
                'webp_path' => $destinationPath,
                'original_size' => $originalSize,
                'webp_size' => $webpSize,
                'reduction_percent' => $reduction
            ];
        }
        
        return ['success' => false, 'error' => 'Erreur lors de la conversion WebP'];
    }
    
    /**
     * Obtient les informations d'une image
     */
    public function getImageInfo($imagePath) {
        if (!file_exists($imagePath)) {
            return ['success' => false, 'error' => 'Fichier introuvable'];
        }
        
        $imageInfo = getimagesize($imagePath);
        if (!$imageInfo) {
            return ['success' => false, 'error' => 'Fichier image invalide'];
        }
        
        return [
            'success' => true,
            'width' => $imageInfo[0],
            'height' => $imageInfo[1],
            'type' => image_type_to_extension($imageInfo[2], false),
            'size' => filesize($imagePath),
            'size_formatted' => $this->formatBytes(filesize($imagePath))
        ];
    }
    
    /**
     * Formate la taille en bytes
     */
    private function formatBytes($size, $precision = 2) {
        $units = ['B', 'KB', 'MB', 'GB'];
        
        for ($i = 0; $size > 1024 && $i < count($units) - 1; $i++) {
            $size /= 1024;
        }
        
        return round($size, $precision) . ' ' . $units[$i];
    }
}
?>