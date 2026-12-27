<?
use US\Helpers\Webp;

if($arParams['DISPLAY']!='N'){?><picture<?if($arResult['PICTURE_CLASS']){?> class="<?=$arResult['PICTURE_CLASS']?>"<?}?>><?}?>
    <?$video_insert = false;?>
    <?foreach ($arParams['SET'] as $arPicture) {
        // по ширине определяем высоту
        $arFile = CFile::GetFileArray($arParams['ID']);
        if($arParams['INSERT_VIDEO'] == 'Y' && $arFile['DESCRIPTION'] && !$video_insert) {
            //у нас в поле Описание к картинке может быть прописана ссылка на видео
            $vk_video_url = $arFile['DESCRIPTION'];
            preg_match('/video-([\d]+)_(\d+)/i', $vk_video_url, $matches);
            if($matches[1] && $matches[2]) {?>
                <iframe allowfullscreen="" allow="autoplay" frameborder="0" width="100%" height="100%" src="https://vk.com/video_ext.php?oid=-<?=$matches[1]?>&amp;id=<?=$matches[2]?>&amp;hd=2&amp;autoplay=1"></iframe>
            <?}
            $video_insert = true;
        }
        $new_width = min($arFile['WIDTH'], $arPicture['width']);
        $kf = $arFile['WIDTH'] / $new_width;
        $new_height = $arFile['HEIGHT'] * $kf;
        if($arPicture['min_width'] != 'none') {
            $filePath = \CFile::ResizeImageGet($arParams['ID'], array("width" => $new_width, "height" => $new_height), $arParams['RESIZE_TYPE'] ? $arParams['RESIZE_TYPE'] : BX_RESIZE_IMAGE_PROPORTIONAL)['src'];
            if($arFile['CONTENT_TYPE'] != 'image/webp') {
                $fileWebpPath = Webp::get($filePath);
                ?>
                <?if($arParams['DISPLAY']!='N'){?><source type="image/webp" media="(min-width: <?=$arPicture['min_width']?>px)" srcset="<?=$fileWebpPath?>"><?}?>
                <?
            }
            ?>
            <?if($arParams['DISPLAY']!='N'){?><source media="(min-width: <?=$arPicture['min_width']?>px)" srcset="<?=$filePath?>"><?}?>
            <?
        } else {
            $filePath = \CFile::ResizeImageGet($arParams['ID'], array("width" => $arPicture['width'], "height" => $new_height), $arParams['RESIZE_TYPE'] ? $arParams['RESIZE_TYPE'] : BX_RESIZE_IMAGE_PROPORTIONAL)['src'];
            $path_parts = pathinfo($filePath);
            if($path_parts['extension'] != 'webp'){
                $fileWebpPath = Webp::get($filePath);
                ?>
                <?if($arParams['DISPLAY']!='N'){?><source srcset="<?=$fileWebpPath?>" type="image/webp"><?}?>
            <? } ?>
            <?if($arParams['DISPLAY']!='N'){?><img src="<?=$filePath?>" alt="<?= $arResult['ALT'] ?>"><?}?>
            <?
        }
    } ?>
    <?if($arParams['DISPLAY']!='N'){?></picture><?php }?>