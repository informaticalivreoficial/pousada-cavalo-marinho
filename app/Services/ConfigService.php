<?php

namespace App\Services;

use App\Repositories\ConfigRepository;
use Illuminate\Support\Facades\Storage;

class ConfigService
{
    protected $configRepository;
    protected $idConfig = 1;

    public function __construct(ConfigRepository $configRepository)
    {
        $this->configRepository = $configRepository;
    }

    public function getConfig()
    {
        $config = $this->configRepository->getConfigById($this->idConfig);
        return $config;
    }

    public function getMetaImg()
    {
        $config = $this->configRepository->getConfigById($this->idConfig);
        $image = $config->metaimg;

        // Funciona com qualquer disco (local ou R2/S3). O Cropper local não
        // pode ser usado porque o arquivo não existe no filesystem do servidor.
        if (empty($image) || !Storage::disk()->exists($image)) {
            return url(asset('backend/assets/images/image.jpg'));
        }

        return Storage::url($image);
    }
}