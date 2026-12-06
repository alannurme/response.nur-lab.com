<?php
namespace App\Helpers;

class RecordMediaHelper {
    public static function extractDriveFolderId($url) {
        if (preg_match('/drive\.google\.com\/(?:drive\/(?:u\/\d+\/)?folders\/|embeddedfolderview\?id=)([a-zA-Z0-9_-]+)/i', $url, $m)) {
            return $m[1];
        }
        return null;
    }

    public static function extractDriveFileId($url) {
        if (preg_match('/drive\.google\.com\/file\/d\/([a-zA-Z0-9_-]+)/i', $url, $m)) {
            return $m[1];
        }
        if (preg_match('/drive\.google\.com\/(?:open|uc)\?[^#]*\bid=([a-zA-Z0-9_-]+)/i', $url, $m)) {
            return $m[1];
        }
        if (preg_match('/lh3\.googleusercontent\.com\/d\/([a-zA-Z0-9_-]+)/i', $url, $m)) {
            return $m[1];
        }
        return null;
    }

    public static function extractYouTubeId($url) {
        if (preg_match('/(?:youtube\.com\/watch\?v=|youtu\.be\/|youtube\.com\/embed\/|youtube\.com\/shorts\/)([a-zA-Z0-9_-]{6,})/i', $url, $m)) {
            return $m[1];
        }
        return null;
    }

    public static function getImageDisplayUrl($url) {
        $url = trim((string)$url);
        if ($url === '') return '';
        $fileId = self::extractDriveFileId($url);
        if ($fileId) {
            return 'https://drive.google.com/thumbnail?id=' . $fileId . '&sz=w1200';
        }
        return $url;
    }

    public static function getEmbedUrl($url) {
        $url = trim((string)$url);
        if ($url === '') return '';
        $ytId = self::extractYouTubeId($url);
        if ($ytId) {
            return 'https://www.youtube.com/embed/' . $ytId;
        }
        $folderId = self::extractDriveFolderId($url);
        if ($folderId) {
            return 'https://drive.google.com/embeddedfolderview?id=' . $folderId . '#grid';
        }
        $fileId = self::extractDriveFileId($url);
        if ($fileId) {
            return 'https://drive.google.com/file/d/' . $fileId . '/preview';
        }
        if (preg_match('/\.pdf(\?|$)/i', $url)) {
            return $url;
        }
        return $url;
    }

    /**
     * Fetch files inside a public/shared Google Drive folder URL (cached 10 minutes)
     */
    public static function fetchDriveFolderItems($folderUrl, $settings = []) {
        $folderId = self::extractDriveFolderId($folderUrl);
        if (!$folderId) return [];

        $cacheKey = 'gdrive_folder_items_' . $folderId;
        $cached = Cache::get($cacheKey);
        if ($cached !== null && is_array($cached)) {
            return $cached;
        }

        $items = [];

        // 1. Try connected Google Drive API if available
        if (!empty($settings['google_drives'])) {
            $drives = json_decode($settings['google_drives'], true);
            if (is_array($drives) && !empty($drives)) {
                require_once APPPATH . 'Helpers/GoogleDrive.php';
                foreach ($drives as $drv) {
                    if (empty($drv['is_active'])) continue;
                    $res = GoogleDrive::listFiles($drv, 100, null, "'{$folderId}' in parents and trashed = false");
                    if (!empty($res['files'])) {
                        foreach ($res['files'] as $f) {
                            $mime = $f['mimeType'] ?? '';
                            $fid = $f['id'] ?? '';
                            if (!$fid) continue;
                            $type = 'doc';
                            if (strpos($mime, 'image/') === 0) $type = 'image';
                            elseif (strpos($mime, 'video/') === 0) $type = 'video';

                            $items[] = [
                                'id' => $fid,
                                'name' => $f['name'] ?? 'File',
                                'type' => $type,
                                'mime' => $mime,
                                'url' => 'https://drive.google.com/file/d/' . $fid . '/view',
                                'preview_url' => 'https://drive.google.com/file/d/' . $fid . '/preview',
                                'thumb_url' => 'https://drive.google.com/thumbnail?id=' . $fid . '&sz=w1000',
                            ];
                        }
                        break;
                    }
                }
            }
        }

        // 2. Fallback: parse public Drive embeddedfolderview HTML
        if (empty($items) && function_exists('curl_init')) {
            $ch = curl_init('https://drive.google.com/embeddedfolderview?id=' . urlencode($folderId) . '#list');
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
            curl_setopt($ch, CURLOPT_TIMEOUT, 6);
            curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0');
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            $html = curl_exec($ch);
            curl_close($ch);

            if ($html && preg_match_all('/<div class="flip-entry" id="entry-([a-zA-Z0-9_-]+)"[^>]*>.*?<div class="flip-entry-title">([^<]+)<\/div>/s', $html, $matches, PREG_SET_ORDER)) {
                foreach ($matches as $m) {
                    $fid = $m[1];
                    $name = html_entity_decode(trim($m[2]), ENT_QUOTES | ENT_HTML5, 'UTF-8');
                    $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
                    $type = 'doc';
                    if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp', 'svg'])) $type = 'image';
                    elseif (in_array($ext, ['mp4', 'mkv', 'mov', 'avi', 'webm', 'm4v'])) $type = 'video';

                    $items[] = [
                        'id' => $fid,
                        'name' => $name,
                        'type' => $type,
                        'mime' => '',
                        'url' => 'https://drive.google.com/file/d/' . $fid . '/view',
                        'preview_url' => 'https://drive.google.com/file/d/' . $fid . '/preview',
                        'thumb_url' => 'https://drive.google.com/thumbnail?id=' . $fid . '&sz=w1000',
                    ];
                }
            }
        }

        Cache::set($cacheKey, $items, 600);
        return $items;
    }

    /**
     * Expand an array of URLs (expanding any Google Drive folder links into individual items)
     */
    public static function expandLinks(array $urls, $preferredType = null, $settings = []) {
        $expanded = [];
        foreach ($urls as $u) {
            $u = trim((string)$u);
            if ($u === '') continue;
            $folderId = self::extractDriveFolderId($u);
            if ($folderId) {
                $folderItems = self::fetchDriveFolderItems($u, $settings);
                if (!empty($folderItems)) {
                    foreach ($folderItems as $fi) {
                        if ($preferredType === null || $fi['type'] === $preferredType) {
                            $expanded[] = $fi;
                        }
                    }
                } else {
                    // Fallback: include the folder itself as an embeddable folder view
                    $expanded[] = [
                        'id' => $folderId,
                        'name' => 'Google Drive Folder',
                        'type' => 'folder',
                        'url' => $u,
                        'preview_url' => 'https://drive.google.com/embeddedfolderview?id=' . $folderId . '#grid',
                        'thumb_url' => '',
                    ];
                }
            } else {
                $expanded[] = [
                    'id' => self::extractDriveFileId($u) ?: '',
                    'name' => basename(parse_url($u, PHP_URL_PATH) ?: $u) ?: $u,
                    'type' => $preferredType ?: 'link',
                    'url' => $u,
                    'preview_url' => self::getEmbedUrl($u),
                    'thumb_url' => self::getImageDisplayUrl($u),
                ];
            }
        }
        return $expanded;
    }
}
