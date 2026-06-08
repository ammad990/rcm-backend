<?php
namespace App\ARP\Image\Services;

/**
 * Class ImageService
 *
 * Provides methods for manipulating images within HTML content,
 * including resizing images, extracting base64 images,
 * and replacing them with URLs.
 */
class ImageService
{
    /**
     * Resize image tags within the provided HTML content
     *
     * This method searches for image tags in the HTML, and adjusts
     * their width to the specified value
     *
     * @param string $html The HTML content containing image tags
     * @param int $width The desired width to set for the images (default: 400)
     * @return string The modified HTML content with resized image widths
     */
    public function resizeImagesInHtml(string $html, int $width = 400): string
    {
        $pattern = '/width="(\d+)"/';
        $replace = 'width="' . $width . '"';
        $html = preg_replace($pattern, $replace, $html);

        $pattern = '/<img src="(.*)">/';
        $replace = '<img width="' . $width . '" src="$1">';
        $html = preg_replace($pattern, $replace, $html);

        return $html;
    }

    /**
     * Extract base64-encoded images from HTML content
     *
     * This method searches the HTML for image tags that contain base64-encoded images
     * and returns them as an array of base64 strings
     *
     * @param string $html The HTML content containing image tags
     * @return array An array of base64 image strings extracted from the HTML
     */
    public function extractBase64Images(string $html): array
    {
        $pattern = '/<img[^>]+src="(data:image\/[^"]+)"/i';
        preg_match_all($pattern, $html, $matches);

        return $matches[1] ?? [];
    }

    /**
     * Replace base64-encoded images with URL-based images in HTML content
     *
     * This method replaces base64-encoded images in the HTML with URLs from
     * the provided replacement array
     *
     * @param string $html The HTML content containing base64-encoded images
     * @param array $replacements An array of URLs to replace base64 images
     * @param int $width The desired width to set for the images (default: 400)
     * @return string The modified HTML content with base64 images replaced by URLs
     */
    public function replaceImagesWithUrls(string $html, array $replacements, int $width = 400): string
    {
        return preg_replace_callback(
            '/<img[^>]+src="(data:image\/[^"]+)"/i',
            function () use (&$replacements, $width) {
                return '<img width="' . $width . '" src="' . array_shift($replacements) . '"';
            },
            $html
        );
    }
}
