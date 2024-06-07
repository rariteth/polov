<?php

namespace argilla\modules\productExportImport\repositories;

use argilla\core\image\imageMaker\command\Resize;
use argilla\core\image\imageMaker\ImageManagerFactory;
use argilla\modules\productExportImport\components\data\DataHelper;
use argilla\modules\productExportImport\entity\RowsList;
use Arr;
use DaoProductImage;
use ManyRecordInserter;
use Yii;

class ProductImageRepository implements RepositoryInterface
{
    protected $table = 'product_img';

    /**
     * @var DaoProductImage
     */
    protected $dao;

    protected $dataHelper;

    protected $thumbnailSettings = [];

    /**
     * AssignmentRepository constructor.
     *
     * @param string $table
     */
    public function __construct()
    {
        $this->dao = new DaoProductImage();
        $this->dataHelper = DataHelper::getInstance();

        \Yii::import('backend.modules.product.ProductModuleConfig');
        $productModuleConfig = \ProductModuleConfig::getInstance();

        $this->thumbnailSettings = $productModuleConfig->getThumbnailsSettings();
    }

    public function saveList(RowsList $rowsList)
    {
        $dataList = $rowsList->getFilteredRowsList($this->table, [0, 10]); // 0 - колонка id продукта, 10 - url


        $productIdList = array_map(function (array $cellArray) {
            return $cellArray['id']->getFormattedValue();
        }, $dataList);

        $uploadUrl = Yii::app()->getModule('product')->getUploadUrl();
        $uploadPath = Yii::app()->getModule('product')->getUploadPath();

        $uploadUrl = rtrim($uploadUrl, '/') . '/';
        $uploadPath = rtrim($uploadPath, '/') . '/';

        if (!is_dir($uploadPath)) {
            \CFileHelper::createDirectory($uploadPath);
        }

        $oldData = $this->getOldData($productIdList);

        $oldGrouped = Arr::map($oldData, 'id', function($v) {
            return [
                'name' => $v['name'],
                'type' => $v['type'],
            ];
        }, 'parent');

        $newData = [];

        $mimes = [
            'bmp' => 'image/x-ms-bmp',
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'gif' => 'image/gif',
            'png' => 'image/png',
            'tif' => 'image/tiff',
            'tiff' => 'image/tiff',
            'tga' => 'image/x-targa',
            'psd' => 'image/vnd.adobe.photoshop',
            'ai' => 'image/vnd.adobe.photoshop',
            'xbm' => 'image/xbm',
            'pxm' => 'image/pxm',
            'webp' => 'image/webp',
        ];

        foreach ($dataList as $item) {
            if (!isset($item['images']) || !isset($item['id']) || !($productId = $item['id']->getFormattedValue())) {
                continue;
            }

            $oldProductImages = $oldGrouped[$productId] ?? [];
            $oldProductImages = array_map(function ($v) use ($uploadUrl) {
                return $uploadUrl . $v['name'];
            }, $oldProductImages);

            $firstIsMain = empty($oldProductImages) || empty(array_filter($oldGrouped[$productId], function ($v) {
                return $v['type'] == 'main';
            }));

            $imageLinks = explode('|', trim($item['images']->getFormattedValue()));
            $imageLinks = array_filter($imageLinks, function ($v) use ($uploadUrl, $oldProductImages) {
                $v = trim($v);

                return strpos($v, 'http') === 0 && !in_array($v, $oldProductImages);
            });

            if ($imageLinks) {
                foreach ($imageLinks as $k => $imageLink) {
                    $ext = pathinfo($imageLink, PATHINFO_EXTENSION);
                    $tmpName = null;
                    $filename = $productId . '-' . md5($imageLink);

                    // если нет расширения, качаем в тпм
                    if (!$ext && function_exists('mime_content_type')) {
                        $tmpName = $uploadPath . 'tpm-' . md5(time() . rand(0, 1000) . $imageLink);

                        if (!$this->uploadFile($imageLink, $tmpName)) {
                            continue;
                        }

                        $mime = mime_content_type($tmpName);
                        $ext = array_search($mime, $mimes);
                    }

                    if (!$ext) {
                        if ($tmpName) {
                            @unlink($tmpName);
                        }

                        continue;
                    }

                    $filename .= '.' . $ext;

                    // файл есть, но записи в бд возможно нет, ниже дубли уберём
                    if (file_exists($uploadPath . $filename)) {
                        if ($tmpName) {
                            @unlink($tmpName);
                        }

                        $r = true;
                    } else {
                        if ($tmpName) {
                            $r = rename($tmpName, $uploadPath . $filename);
                        } else {
                            $r = $this->uploadFile($imageLink, $uploadPath . $filename);

                            if ($r) {
                                if (function_exists('mime_content_type')) {
                                    $mime = mime_content_type($uploadPath . $filename);

                                    // по ссылке была не фотка
                                    if (strpos($mime, 'image/') !== 0) {
                                        @unlink($uploadPath . $filename);
                                        continue;
                                    }
                                } else {
                                    //todo
                                }
                            }
                        }
                    }

                    if ($r) {
                        $newData[] = [
                            'parent' => $productId,
                            'name' => $filename,
                            'notice' => '',
                            'position' => '0',
                            'type' => $firstIsMain ? 'main' : 'gallery',
                            'filter' => '',
                            'xml' => $firstIsMain ? '1' : '0',
                        ];

                        if ($firstIsMain) {
                            $firstIsMain = false;
                        }
                    }
                }
            }

        }

        foreach ($newData as $k => $newDatum) {
            foreach ($oldData as $oldDatum) {
                if ($oldDatum['parent'] == $newDatum['parent'] && $oldDatum['name'] == $newDatum['name']) {
                    unset($newData[$k]);
                }
            }
        }

        if (!empty($newData)) {
            $dataForWrite = array_merge($oldData, $newData);

            $this->update($dataForWrite);
//            $this->thumbsCreate($dataForWrite); // тумбы будем через команду image resizeMissingProductImages
        } else {
//            $this->thumbsCreate($oldData);
        }
    }

    /**
     * @param $fromUrl
     * @param $toPath
     * @return bool
     */
    protected function uploadFile($fromUrl, $toPath)
    {
        $opts = [
            'http' => [
                'method' => 'GET',
                'header' => implode("\r\n", ['Accept: *', 'User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/76.0.3809.132 Edg/44.18362.267.0'])
            ]
        ];

        $context = stream_context_create($opts);

        $image = file_get_contents($fromUrl, false, $context);

        if ($image) {
            return (bool)file_put_contents($toPath, $image);
        }

        return false;
    }


    protected function getOldData($productIdList): array
    {
        return $this->dao->getImagesByAttributes(['parent' => $productIdList]);
    }

    protected function update(array $dataList)
    {
        if (empty($dataList))
            return;

        // ManyRecordInserter::REPLACE_INTO_MODE удалит все связанные по внешним ключам записи, поэтому оталючаем проверку
        $this->dao->getCommandBuilder()->createSqlCommand('SET FOREIGN_KEY_CHECKS=0')->execute();
        $updator = $this->dao->createInsertor(1000, ManyRecordInserter::REPLACE_INTO_MODE);
        $updator->setAttributesList($dataList);
        $updator->save(true);
        $this->dao->getCommandBuilder()->createSqlCommand('SET FOREIGN_KEY_CHECKS=1')->execute();
    }

    protected function thumbsCreate(array $newData)
    {
        $thumbnails = $this->thumbnailSettings;
        $imageManager = ImageManagerFactory::createImageManager();

        $uploadPath = Yii::app()->getModule('product')->getUploadPath();
        $uploadPath = rtrim($uploadPath, '/') . '/';

        foreach ($newData as $datum) {
            foreach ($thumbnails as $prefix => $thumbnail) {
                if ($prefix == 'origin')
                    continue;

                list($w, $h) = $thumbnail;

                $resizeTemplate = new Resize($imageManager);
                $resizeTemplate->setQuality(95);
                $resizeTemplate->setPrefix($prefix . '_');
                $resizeTemplate->setWidth($w);
                $resizeTemplate->setHeight($h);
                $resizeTemplate->setSourceFilePath($uploadPath . $datum['name']);
                $resizeTemplate->setOutputDir($uploadPath);

                if (file_exists($resizeTemplate->getSourceFilePath()) && !file_exists($resizeTemplate->getOutputFilePath())) {
                    $resizeTemplate->execute();
                }
            }
        }
    }
}
