@extends('layout')
 
@section('title', 'ფოტოების ატვირთვა')
 
@section('content')
      
<div class="content">
    <div class="page-header">
        <h1 class="page-title">ფოტოების ატვირთვა</h1>
        <div class="breadcrumbs">
            <a href="#">მთავარი</a>
            <span>/</span>
            <span>ფოტოების ატვირთვა</span>
        </div>
    </div>
    
    <!-- Dropzone Section -->
    <div class="dropzone-section" style="
        background-color: white;
        border-radius: 8px;
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.05);
        padding: 30px;
        margin-bottom: 30px;
    ">
        <h2 style="
            font-size: 20px;
            margin-bottom: 20px;
            color: #343a40;
            padding-bottom: 10px;
            border-bottom: 1px solid #e9ecef;
        ">
            <i class="fas fa-cloud-upload-alt" style="margin-right: 10px; color: #793cfb;"></i>
            ფოტოების ატვირთვა
        </h2>
        
        <form action="/upload" class="dropzone" id="photoUpload" style="
            border: 2px dashed #793cfb;
            border-radius: 5px;
            background: rgba(121, 60, 251, 0.05);
            min-height: 200px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        ">
            <div class="dz-message" style="text-align: center;">
                <i class="fas fa-cloud-upload-alt" style="font-size: 48px; color: #793cfb; margin-bottom: 10px;"></i>
                <h3 style="color: #343a40; margin-bottom: 5px;">გადაათრიეთ ფოტოები აქ</h3>
                <p style="color: #6c757d;">ან დააწკაპუნეთ ასატვირთად</p>
            </div>
        </form>
    </div>
    
    <!-- Uploaded Photos Section -->
    <div class="uploaded-photos" style="
        background-color: white;
        border-radius: 8px;
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.05);
        padding: 30px;
    ">
        <h2 style="
            font-size: 20px;
            margin-bottom: 20px;
            color: #343a40;
            padding-bottom: 10px;
            border-bottom: 1px solid #e9ecef;
        ">
            <i class="fas fa-images" style="margin-right: 10px; color: #793cfb;"></i>
            ატვირთული ფოტოები
        </h2>
        
        <div id="photoGallery" style="
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            gap: 15px;
            max-height: 500px;
            overflow-y: auto;
            padding: 10px;
        ">
            <!-- Existing photos will be loaded here -->
            @foreach($photos as $photo)
                <div class="photo-item" style="
                    position: relative;
                    border-radius: 5px;
                    overflow: hidden;
                    height: 150px;
                ">
                    <img src="{{ Storage::url($photo->path) }}" alt="Uploaded photo" style="
                        width: 100%;
                        height: 100%;
                        object-fit: cover;
                    ">
                    <button class="delete-photo" data-id="{{ $photo->id }}" style="
                        position: absolute;
                        top: 5px;
                        right: 5px;
                        background-color: rgba(220, 53, 69, 0.8);
                        color: white;
                        border: none;
                        width: 25px;
                        height: 25px;
                        border-radius: 50%;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        cursor: pointer;
                    ">
                        <i class="fas fa-times" style="font-size: 12px;"></i>
                    </button>
                </div>
            @endforeach
            
            @if(count($photos) === 0)
                <div class="no-photos" style="
                    grid-column: 1 / -1;
                    text-align: center;
                    padding: 40px 0;
                    color: #6c757d;
                ">
                    <i class="fas fa-images" style="font-size: 48px; margin-bottom: 15px; color: #e9ecef;"></i>
                    <p>ჯერ არ არის ატვირთული ფოტოები</p>
                </div>
            @endif
        </div>
    </div>
    
    <!-- Styles -->
    <style>
        .dropzone .dz-preview .dz-image {
            border-radius: 5px;
        }
        
        .dropzone .dz-preview .dz-details {
            background: rgba(121, 60, 251, 0.8);
        }
        
        .dropzone .dz-preview .dz-remove {
            font-size: 14px;
            text-decoration: none;
            color: #dc3545;
        }
        
        .delete-photo:hover {
            background-color: #dc3545 !important;
            transform: scale(1.1);
        }
    </style>
    
    <!-- JavaScript -->
    <script src="https://unpkg.com/dropzone@5/dist/min/dropzone.min.js"></script>
    <link rel="stylesheet" href="https://unpkg.com/dropzone@5/dist/min/dropzone.min.css" type="text/css" />
    
    <script>
        // Initialize Dropzone
        Dropzone.autoDiscover = false;
        
        document.addEventListener('DOMContentLoaded', function() {
            // Photo Upload Dropzone
            const photoDropzone = new Dropzone("#photoUpload", {
                url: "/upload",
                paramName: "photo",
                maxFilesize: 5, // MB
                acceptedFiles: "image/*",
                addRemoveLinks: true,
                parallelUploads: 10,
                dictDefaultMessage: "გადაათრიეთ ფოტოები აქ",
                dictFallbackMessage: "თქვენი ბრაუზერი არ უჭერს მხარს ფაილების გადათრევას.",
                dictFileTooBig: "ფაილი ძალიან დიდია ({{filesize}}MB). მაქსიმალური ზომა: {{maxFilesize}}MB.",
                dictInvalidFileType: "ამ ტიპის ფაილის ატვირთვა არ შეიძლება.",
                dictResponseError: "სერვერმა გასცა პასუხი {{statusCode}} კოდით.",
                dictCancelUpload: "ატვირთვის გაუქმება",
                dictUploadCanceled: "ატვირთვა გაუქმებულია",
                dictRemoveFile: "ფოტოს წაშლა",
                dictMaxFilesExceeded: "მაქსიმუმ {{maxFiles}} ფოტოს ატვირთვა შეგიძლიათ."
            });
            
            // On upload success
            photoDropzone.on("success", function(file, response) {
                // Refresh the photo gallery
                fetchPhotos();
                
                // Remove the preview
                this.removeFile(file);
            });
            
            // Delete photo button
            document.getElementById('photoGallery').addEventListener('click', function(e) {
                if (e.target.closest('.delete-photo')) {
                    const button = e.target.closest('.delete-photo');
                    const photoId = button.dataset.id;
                    
                    if (confirm('დარწმუნებული ხართ, რომ გსურთ ამ ფოტოს წაშლა?')) {
                        fetch('/photos/' + photoId, {
                            method: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                                'Content-Type': 'application/json'
                            }
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                // Remove the photo element
                                button.closest('.photo-item').remove();
                                
                                // Check if gallery is empty
                                if (document.querySelectorAll('.photo-item').length === 0) {
                                    const gallery = document.getElementById('photoGallery');
                                    gallery.innerHTML = `
                                        <div class="no-photos" style="grid-column: 1 / -1; text-align: center; padding: 40px 0; color: #6c757d;">
                                            <i class="fas fa-images" style="font-size: 48px; margin-bottom: 15px; color: #e9ecef;"></i>
                                            <p>ჯერ არ არის ატვირთული ფოტოები</p>
                                        </div>
                                    `;
                                }
                            }
                        });
                    }
                }
            });
            
            // Function to fetch and display photos
            function fetchPhotos() {
                fetch('/photos')
                    .then(response => response.json())
                    .then(photos => {
                        const gallery = document.getElementById('photoGallery');
                        
                        if (photos.length > 0) {
                            let html = '';
                            photos.forEach(photo => {
                                html += `
                                    <div class="photo-item" style="position: relative; border-radius: 5px; overflow: hidden; height: 150px;">
                                        <img src="${photo.url}" alt="Uploaded photo" style="width: 100%; height: 100%; object-fit: cover;">
                                        <button class="delete-photo" data-id="${photo.id}" style="position: absolute; top: 5px; right: 5px; background-color: rgba(220, 53, 69, 0.8); color: white; border: none; width: 25px; height: 25px; border-radius: 50%; display: flex; align-items: center; justify-content: center; cursor: pointer;">
                                            <i class="fas fa-times" style="font-size: 12px;"></i>
                                        </button>
                                    </div>
                                `;
                            });
                            
                            gallery.innerHTML = html;
                        } else {
                            gallery.innerHTML = `
                                <div class="no-photos" style="grid-column: 1 / -1; text-align: center; padding: 40px 0; color: #6c757d;">
                                    <i class="fas fa-images" style="font-size: 48px; margin-bottom: 15px; color: #e9ecef;"></i>
                                    <p>ჯერ არ არის ატვირთული ფოტოები</p>
                                </div>
                            `;
                        }
                    });
            }
        });
    </script>
</div>

@endsection