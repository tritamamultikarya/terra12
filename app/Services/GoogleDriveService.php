<?php

namespace App\Services;

use Google\Client;
use Google\Service\Drive;
use Google\Service\Drive\DriveFile;
use Illuminate\Http\UploadedFile;

class GoogleDriveService
{
    protected Client $client;
    protected Drive $drive;

    public function __construct()
    {
        $this->client = new Client();

        $this->client->setApplicationName(
            config('app.name')
        );

        $this->client->setAuthConfig(
            config('google.drive.credentials')
        );

        $this->client->setScopes([
            Drive::DRIVE
        ]);

        $this->drive = new Drive(
            $this->client
        );
    }

    /**
     * Upload file ke Google Drive
     */
    public function upload(
        UploadedFile $file,
        ?string $fileName = null
    ): DriveFile {

        $fileName = $fileName ?: $file->getClientOriginalName();

        $folderId = config(
            'google.drive.folder_id'
        );

        $driveFile = new DriveFile([
            'name' => $fileName,
            'parents' => [
                $folderId
            ],
        ]);

        return $this->drive->files->create(
            $driveFile,
            [
                'data' => file_get_contents(
                    $file->getRealPath()
                ),
                'mimeType' => $file->getMimeType(),
                'uploadType' => 'multipart',
                'fields' => 'id,name,mimeType,size,webViewLink',
            ]
        );
    }

    /**
     * Upload dari path file lokal
     */
    public function uploadPath(
        string $path,
        ?string $fileName = null,
        ?string $mimeType = null
    ): DriveFile {

        $fileName = $fileName ?: basename($path);

        $mimeType = $mimeType ?: mime_content_type($path);

        $folderId = config(
            'google.drive.folder_id'
        );

        $driveFile = new DriveFile([
            'name' => $fileName,
            'parents' => [
                $folderId
            ],
        ]);

        return $this->drive->files->create(
            $driveFile,
            [
                'data' => file_get_contents($path),
                'mimeType' => $mimeType,
                'uploadType' => 'multipart',
                'fields' => 'id,name,mimeType,size,webViewLink',
            ]
        );
    }

    /**
     * Delete file
     */
    public function delete(string $fileId): void
    {
        $this->drive->files->delete(
            $fileId
        );
    }

    /**
     * Download file
     */
    public function download(string $fileId)
    {
        return $this->drive->files->get(
            $fileId,
            [
                'alt' => 'media'
            ]
        );
    }

    /**
     * Ambil informasi file
     */
    public function getFile(string $fileId)
    {
        return $this->drive->files->get(
            $fileId,
            [
                'fields' => 'id,name,mimeType,size,webViewLink'
            ]
        );
    }
}