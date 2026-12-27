<?php

namespace US\Helpers;

use CFile;

/**
 * Class Image для работы с картинками
 *
 * @package Sibagro\Helpers
 */
class Image
{
    /**
     * Метод создает обрезанную копию картинки
     *
     * @param string|null $path
     * @param array       $size
     * @param int         $type
     *
     * @return string
     */
    public static function resize(?string $path = '', array $size = [], $type = BX_RESIZE_IMAGE_PROPORTIONAL): string
    {
        if ($path === null || empty($path)) {
            return '';
        }
        $absolutePath = $_SERVER['DOCUMENT_ROOT'] . $path;

        if (! file_exists($absolutePath)) {

            return $path;
        }

        $resizedPathList                              = explode('/', $path);
        $resizedPathList[count($resizedPathList)]     = $resizedPathList[count($resizedPathList) - 1];
        $resizedPathList[count($resizedPathList) - 2] = $size['width'] . '_' . $size['height'] . '_' . BX_RESIZE_IMAGE_PROPORTIONAL;

        $resizedPath         = '/upload/resize_cache' . implode('/', $resizedPathList);
        $absoluteResizedPath = $_SERVER['DOCUMENT_ROOT'] . $resizedPath;

        if (file_exists($absoluteResizedPath)) {
            return $resizedPath;
        } else {
            $imageInfo = getimagesize($absolutePath);
            if ($imageInfo[0] < $size['width'] && $imageInfo[1] < $size['height'] && $type === BX_RESIZE_IMAGE_PROPORTIONAL) {
                return $path;
            }
            copy($absolutePath, $absoluteResizedPath);
            $res = CFile::ResizeImageFile($absolutePath, $absoluteResizedPath, $size, $type);

            if ($res) {
                return $resizedPath;
            }

            return $path;
        }
    }
}