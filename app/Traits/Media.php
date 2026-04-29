<?php

namespace App\Traits;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Image;

trait Media
{
    public $basePath = '';
    public $originalPath = '';
    public $file = '';
    public $name = '';
    public $thumbPath = '';
    public $thumb = false;
    public $storageFolder = 'storage/';
    public $imageResize = [];
    public $thumbResize = [300, 300];

    //Common File Upload Function...
    private function upload()
    {
        $file = $this->file;
        if ($this->name) {
            $fileName = Str::slug($this->name, '-').'.'.$file->getClientOriginalExtension();
        } else {
            $newName = str_replace('.'.$file->getClientOriginalExtension(), '', $file->getClientOriginalName());
            $fileName = time().'-'.Str::slug($newName, '-').'.'.$file->getClientOriginalExtension();
        }
        $data['name'] = $fileName;
        $data['originalName'] = $file->getClientOriginalName();
        $data['size'] = $file->getSize();
//        $data['mime_type'] = $file->getMimeType();
        $data['ext'] = $file->getClientOriginalExtension();
        $data['url'] = url($this->storageFolder.$this->originalPath.$data['name']);

        $hasImageLib = extension_loaded('gd') || extension_loaded('imagick');

        //If real image need to resize...
        if ($hasImageLib && !empty($this->imageResize)) {
            $file = Image::make($file)->resize($this->imageResize[0], $this->imageResize[1]);
            Storage::disk('public')->put($this->originalPath.'/'.$fileName, (string) $file->encode());
        } else {
            Storage::disk('public')->putFileAs($this->originalPath, $file, $data['name']);
        }

        if ($hasImageLib && $this->thumb) {
            $fullOriginalPath = Storage::disk('public')->path($this->originalPath.'/'.$data['name']);
            $fullThumbPath = Storage::disk('public')->path($this->thumbPath.'/'.$data['name']);
            
            Image::make($fullOriginalPath)
                ->resize($this->thumbResize[0], $this->thumbResize[1])
                ->save($fullThumbPath);
        }
        return $data;
    }

    //Upload Image ("$definePath" and "$definePath/thumb") folder....
    public function imageUpload($requestFile, $path, $thumb = false, $name = null, $imageResize = [], $thumbResize = [300, 300])
    {
        //Path Create...
        $realPath = $this->basePath.$path.'/';
        if (!Storage::exists($realPath)) {
            Storage::makeDirectory($realPath);
        }

        if (!Storage::exists($realPath.'thumb') && $thumb) {
            Storage::makeDirectory($realPath.'thumb');
        }

        $this->file = $requestFile;
        $this->originalPath = $realPath;
        $this->thumbPath = $realPath.'thumb';
        $this->thumb = $thumb;
        $this->name = $name;
        $this->imageResize = $imageResize;
        $this->thumbResize = $thumbResize;
        return $this->upload();
    }

    //Upload Video in "$definePath" folder....
    public function videoUpload($requestFile, $path, $name = null)
    {
        //Path Create...
        $realPath = $this->basePath.$path.'/';
        if (!Storage::exists($realPath)) {
            Storage::makeDirectory($realPath);
        }

        $this->file = $requestFile;
        $this->originalPath = $realPath;
        $this->name = $name;
        return $this->upload();
    }

    //Upload AnyFile in "$definePath" folder....
    public function anyUpload($requestFile, $path, $name = null)
    {
        //Path Create...
        $realPath = $this->basePath.$path.'/';
        if (!Storage::exists($realPath)) {
            Storage::makeDirectory($realPath);
        }

        $this->file = $requestFile;
        $this->originalPath = $realPath;
        $this->name = $name;
        return $this->upload();
    }


    //Upload Content in "$definePath" folder....
    public function contentUpload($content, $path, $name)
    {
        //Path Create...
        $realPath = $this->basePath.$path.'/';
        if (!Storage::exists($realPath)) {
            Storage::makeDirectory($realPath);
        }

        Storage::put($name, $content);

        $data['name'] = $name;
        $data['url'] = $path.'/'.$name;
        return $data;
    }

    //Only thumb image create in "$definePath/thumb" folder....
    public function thumb($path, $file, $thumbPath = false, $thumbWidth = 300, $thumbHeight = 300)
    {
        if (!(extension_loaded('gd') || extension_loaded('imagick'))) {
            return false;
        }

        $realPath = $this->basePath.$path;
        if (!$thumbPath) {
            $thumbPath = $this->basePath.$path.'/thumb';
        }

        if (!Storage::disk('public')->exists($thumbPath)) {
            Storage::disk('public')->makeDirectory($thumbPath);
        }

        $fullPath = Storage::disk('public')->path($realPath.'/'.$file);
        $fullThumbPath = Storage::disk('public')->path($thumbPath.'/'.$file);

        $img = Image::make($fullPath)
            ->resize($thumbWidth, $thumbHeight)
            ->save($fullThumbPath);

        if (isset($img->filename)) {
            return true;
        } else {
            return false;
        }
    }

    //Delete file "$definePath" folder....
    public function mediaDelete($path, $file, $thumb = false)
    {
        $path = $this->basePath.$path.'/';
        if (Storage::disk('public')->exists($path.'/'.$file)) {
            Storage::disk('public')->delete($path.'/'.$file);

            if ($thumb) {
                Storage::disk('public')->delete($path.'/thumb/'.$file);
            }
            return true;
        }
        return false;
    }

    //Delete file "$definePath" folder....
    public function removeDir($path)
    {
        $realPath = $this->basePath.$path.'/';
        if (Storage::exists($realPath)) {
            Storage::deleteDirectory($realPath);
        }
        return true;
    }
}
