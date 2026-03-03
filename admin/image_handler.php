<?php
// image_handler.php - Using ImageMagick for superior compression

class ImageHandler {
    private $upload_dir;
    private $cache_dir;
    private $max_width = 1200;
    private $max_height = 1200;
    private $jpeg_quality = 82;
    private $use_imagick = true;
    
    public function __construct($upload_dir = '../uploads/', $cache_dir = '../cache/') {
    $this->upload_dir = $upload_dir;
    $this->cache_dir = $cache_dir;
    
    // Check if ImageMagick is available
    $this->use_imagick = extension_loaded('imagick');
    
    if (!is_dir($this->upload_dir)) {
        mkdir($this->upload_dir, 0755, true);
        chmod($this->upload_dir, 0755); // Ensure proper permissions
    }
    if (!is_dir($this->cache_dir)) {
        mkdir($this->cache_dir, 0755, true);
        chmod($this->cache_dir, 0755);
    }
    
    // Lower default quality for better compression
    $this->jpeg_quality = 75;
}
    /**
     * Upload and optimize image
     */
    public function handleUpload($fileArray, $currentImage = '') {
        if (!isset($fileArray) || $fileArray['error'] !== UPLOAD_ERR_OK) {
            return $currentImage;
        }
        
        $fileTmpPath = $fileArray['tmp_name'];
        $originalName = basename($fileArray['name']);
        $fileType = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
        
        // Allowed file types
        $allowedTypes = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        if (!in_array($fileType, $allowedTypes)) {
            return $currentImage;
        }
        
        // Get original file info
        $originalSize = filesize($fileTmpPath);
        list($origWidth, $origHeight) = getimagesize($fileTmpPath);
        
        // Check if resize is needed
        $needsResize = ($origWidth > $this->max_width || $origHeight > $this->max_height);
        
        // Generate unique filename
        $newFileName = uniqid() . '_' . time() . '.' . $fileType;
        $destPath = $this->upload_dir . $newFileName;
        
        // Use ImageMagick if available, otherwise fallback to GD
        if ($this->use_imagick) {
            $result = $this->compressWithImageMagick($fileTmpPath, $destPath, $needsResize, $origWidth, $origHeight, $originalSize);
        } else {
            $result = $this->compressWithGD($fileTmpPath, $destPath, $fileType, $needsResize, $origWidth, $origHeight, $originalSize);
        }
        
        if ($result) {
            $this->deleteOldImage($currentImage);
            return 'uploads/' . $newFileName;
        }
        
        return $currentImage;
    }
    
    /**
     * Compress using ImageMagick (Better compression!)
     */
   /**
 * Compress using ImageMagick (Fixed version)
 */
private function compressWithImageMagick($sourcePath, $destPath, $needsResize, $origWidth, $origHeight, $originalSize) {
    try {
        $image = new Imagick($sourcePath);
        $format = strtolower($image->getImageFormat());
        
        // Calculate new dimensions if resize needed
        if ($needsResize) {
            $ratio = min($this->max_width / $origWidth, $this->max_height / $origHeight);
            $newWidth = round($origWidth * $ratio);
            $newHeight = round($origHeight * $ratio);
            
            $image->resizeImage($newWidth, $newHeight, Imagick::FILTER_LANCZOS, 1);
        }
        
        // STRONG OPTIMIZATION SETTINGS
        $image->setImageCompressionQuality($this->jpeg_quality);
        
        // Remove all metadata to reduce size
        $image->stripImage();
        
        // Format-specific optimizations
        if (in_array($format, ['jpeg', 'jpg'])) {
            $image->setImageCompression(Imagick::COMPRESSION_JPEG);
            $image->setInterlaceScheme(Imagick::INTERLACE_PLANE);
            // Use optimized JPEG settings
            $image->setSamplingFactors(['2x2', '1x1', '1x1']); // 4:2:0 chroma subsampling
        } elseif ($format == 'png') {
            $image->setImageCompression(Imagick::COMPRESSION_ZIP);
            // Reduce colors for PNG (if not transparent)
            if (!$image->getImageAlphaChannel()) {
                $image->setImageDepth(8);
                $image->quantizeImage(256, Imagick::COLORSPACE_SRGB, 0, false, false);
            }
        }
        
        // Write optimized image
        $image->writeImage($destPath);
        $image->clear();
        $image->destroy();
        
        // CRITICAL FIX: If new file is LARGER, use more aggressive compression
        if (file_exists($destPath)) {
            $newSize = filesize($destPath);
            
            // If file got bigger, use more aggressive settings
            if ($newSize > $originalSize) {
                @unlink($destPath);
                return $this->aggressiveCompress($sourcePath, $destPath, $needsResize, $origWidth, $origHeight);
            }
            
            return true;
        }
        
        return false;
        
    } catch (Exception $e) {
        error_log("ImageMagick Error: " . $e->getMessage());
        return copy($sourcePath, $destPath);
    }
}

/**
 * Aggressive compression for problematic images
 */
private function aggressiveCompress($sourcePath, $destPath, $needsResize, $origWidth, $origHeight) {
    try {
        $image = new Imagick($sourcePath);
        $format = strtolower($image->getImageFormat());
        
        if ($needsResize) {
            $ratio = min($this->max_width / $origWidth, $this->max_height / $origHeight);
            $newWidth = round($origWidth * $ratio);
            $newHeight = round($origHeight * $ratio);
            $image->resizeImage($newWidth, $newHeight, Imagick::FILTER_LANCZOS, 1);
        }
        
        // AGGRESSIVE SETTINGS
        $image->setImageCompressionQuality(65); // Lower quality for smaller size
        $image->stripImage();
        
        // Convert to WebP for smallest file size
        $webpPath = preg_replace('/\.[^\.]+$/', '.webp', $destPath);
        $image->setImageFormat('webp');
        $image->setImageCompressionQuality(75);
        
        $image->writeImage($webpPath);
        $image->clear();
        $image->destroy();
        
        return true;
        
    } catch (Exception $e) {
        // Fallback: just copy original
        return copy($sourcePath, $destPath);
    }
}
    
    /**
     * Compress using GD (Fallback)
     */
    private function compressWithGD($sourcePath, $destPath, $fileType, $needsResize, $origWidth, $origHeight, $originalSize) {
        // Load image
        $sourceImage = $this->loadImage($sourcePath, $fileType);
        if (!$sourceImage) {
            return copy($sourcePath, $destPath);
        }
        
        // Calculate new dimensions
        if ($needsResize) {
            $ratio = min($this->max_width / $origWidth, $this->max_height / $origHeight);
            $newWidth = round($origWidth * $ratio);
            $newHeight = round($origHeight * $ratio);
        } else {
            $newWidth = $origWidth;
            $newHeight = $origHeight;
        }
        
        // Create new image
        $newImage = imagecreatetruecolor($newWidth, $newHeight);
        
        // Preserve transparency for PNG/GIF/WebP
        if (in_array($fileType, ['png', 'gif', 'webp'])) {
            imagealphablending($newImage, false);
            imagesavealpha($newImage, true);
            $transparent = imagecolorallocatealpha($newImage, 255, 255, 255, 127);
            imagefilledrectangle($newImage, 0, 0, $newWidth, $newHeight, $transparent);
        }
        
        // Resample
        imagecopyresampled($newImage, $sourceImage, 0, 0, 0, 0, 
                          $newWidth, $newHeight, $origWidth, $origHeight);
        
        // Save based on type
        $success = false;
        switch ($fileType) {
            case 'jpg':
            case 'jpeg':
                $success = imagejpeg($newImage, $destPath, $this->jpeg_quality);
                break;
            case 'png':
                $success = imagepng($newImage, $destPath, 6);
                break;
            case 'gif':
                $success = imagegif($newImage, $destPath);
                break;
            case 'webp':
                $success = imagewebp($newImage, $destPath, $this->jpeg_quality);
                break;
        }
        
        // Clean up
        imagedestroy($sourceImage);
        imagedestroy($newImage);
        
        // If new file is larger, use original
        if ($success && file_exists($destPath)) {
            $newSize = filesize($destPath);
            if ($newSize > $originalSize && !$needsResize) {
                @unlink($destPath);
                return copy($sourcePath, $destPath);
            }
            return true;
        }
        
        return false;
    }
    
    /**
     * Load image with GD
     */
    private function loadImage($filepath, $type) {
        switch ($type) {
            case 'jpg':
            case 'jpeg':
                return @imagecreatefromjpeg($filepath);
            case 'png':
                return @imagecreatefrompng($filepath);
            case 'gif':
                return @imagecreatefromgif($filepath);
            case 'webp':
                return @imagecreatefromwebp($filepath);
            default:
                return false;
        }
    }
    
    /**
     * Delete old image and cache
     */
    private function deleteOldImage($imagePath) {
        if ($imagePath && file_exists('../' . $imagePath)) {
            @unlink('../' . $imagePath);
            $this->clearCache($imagePath);
        }
    }
    
    /**
     * Clear cached versions
     */
    private function clearCache($imagePath) {
        $pathInfo = pathinfo($imagePath);
        $pattern = $this->cache_dir . $pathInfo['filename'] . '_*';
        
        foreach (glob($pattern) as $cachedFile) {
            @unlink($cachedFile);
        }
    }
    
    /**
     * Get cached version of image
     */
    public function getCachedImage($imagePath, $width = null, $height = null) {
        if (empty($imagePath) || !file_exists('../' . $imagePath)) {
            return $imagePath;
        }
        
        if (!$width && !$height) {
            return $imagePath;
        }
        
        $pathInfo = pathinfo($imagePath);
        $cacheFilename = $pathInfo['filename'] . '_' . ($width ?: 'auto') . 'x' . ($height ?: 'auto') . '.' . $pathInfo['extension'];
        $cachePath = $this->cache_dir . $cacheFilename;
        
        if (file_exists($cachePath) && filemtime($cachePath) >= filemtime('../' . $imagePath)) {
            return 'cache/' . $cacheFilename;
        }
        
        // Use ImageMagick for caching if available
        if ($this->use_imagick) {
            try {
                $image = new Imagick('../' . $imagePath);
                
                list($origWidth, $origHeight) = getimagesize('../' . $imagePath);
                
                if ($width && !$height) {
                    $height = round($origHeight * ($width / $origWidth));
                } elseif ($height && !$width) {
                    $width = round($origWidth * ($height / $origHeight));
                }
                
                $image->resizeImage($width, $height, Imagick::FILTER_LANCZOS, 1);
                $image->setImageCompressionQuality($this->jpeg_quality);
                $image->stripImage();
                $image->writeImage($cachePath);
                $image->clear();
                $image->destroy();
                
                return 'cache/' . $cacheFilename;
            } catch (Exception $e) {
                // Fallback to original
                return $imagePath;
            }
        }
        
        // Fallback to GD
        $sourceImage = $this->loadImage('../' . $imagePath, $pathInfo['extension']);
        if (!$sourceImage) {
            return $imagePath;
        }
        
        list($origWidth, $origHeight) = getimagesize('../' . $imagePath);
        
        if ($width && !$height) {
            $height = round($origHeight * ($width / $origWidth));
        } elseif ($height && !$width) {
            $width = round($origWidth * ($height / $origHeight));
        }
        
        $cachedImage = imagecreatetruecolor($width, $height);
        
        if (in_array($pathInfo['extension'], ['png', 'gif', 'webp'])) {
            imagealphablending($cachedImage, false);
            imagesavealpha($cachedImage, true);
            $transparent = imagecolorallocatealpha($cachedImage, 255, 255, 255, 127);
            imagefilledrectangle($cachedImage, 0, 0, $width, $height, $transparent);
        }
        
        imagecopyresampled($cachedImage, $sourceImage, 0, 0, 0, 0, 
                          $width, $height, $origWidth, $origHeight);
        
        if ($pathInfo['extension'] == 'png') {
            imagepng($cachedImage, $cachePath, 6);
        } elseif ($pathInfo['extension'] == 'webp') {
            imagewebp($cachedImage, $cachePath, $this->jpeg_quality);
        } elseif ($pathInfo['extension'] == 'gif') {
            imagegif($cachedImage, $cachePath);
        } else {
            imagejpeg($cachedImage, $cachePath, $this->jpeg_quality);
        }
        
        imagedestroy($sourceImage);
        imagedestroy($cachedImage);
        
        return 'cache/' . $cacheFilename;
    }
    
    /**
     * Set compression quality
     */
    public function setCompressionQuality($quality = 82) {
        $this->jpeg_quality = max(0, min(100, $quality));
    }
    
    /**
     * Set maximum dimensions
     */
    public function setMaxDimensions($width, $height) {
        $this->max_width = $width;
        $this->max_height = $height;
    }
    
    /**
     * Clean up old cache
     */
    public function cleanOldCache($days = 30) {
        $files = glob($this->cache_dir . '*');
        $now = time();
        $deleted = 0;
        
        foreach ($files as $file) {
            if (is_file($file)) {
                if ($now - filemtime($file) >= 60 * 60 * 24 * $days) {
                    @unlink($file);
                    $deleted++;
                }
            }
        }
        
        return $deleted;
    }
    
    /**
     * Get file size info
     */
    public function getFileSizeInfo($filepath) {
        if (!file_exists($filepath)) {
            return null;
        }
        
        $bytes = filesize($filepath);
        $units = ['B', 'KB', 'MB', 'GB'];
        $i = floor(log($bytes, 1024));
        
        return round($bytes / pow(1024, $i), 2) . ' ' . $units[$i];
    }
}
?>