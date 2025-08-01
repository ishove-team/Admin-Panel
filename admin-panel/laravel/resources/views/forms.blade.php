@extends('layout')
 
@section('title', 'Admin-Panel')
 
@section('content')
     
    <!-- Content -->
    <div class="content">
        <div class="page-header">
            <h1 class="page-title">ფორმა და სია</h1>
            <div class="breadcrumbs">
                <a href="#">მთავარი</a>
                <span>/</span>
                <span>ფორმა და სია</span>
            </div>
        </div>
        
        <!-- Form Section -->
        <div class="form-section" style="
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.05);
            padding: 25px;
            margin-bottom: 30px;
        ">
            <h2 class="section-title" style="
                font-size: 18px;
                font-weight: 600;
                margin-bottom: 20px;
                color: #343a40;
                padding-bottom: 10px;
                border-bottom: 1px solid #e9ecef;
            ">ინფორმაციის დამატება</h2>
            
            <form id="dataForm" style="
                display: grid;
                grid-template-columns: repeat(2, 1fr);
                gap: 20px;
            ">
                <!-- All your existing form fields remain unchanged -->
                <!-- Row 1 -->
                <div class="form-group" style="margin-bottom: 15px;">
                    <label for="field1" style="
                        display: block;
                        margin-bottom: 8px;
                        font-weight: 500;
                        color: #495057;
                    ">ველი 1</label>
                    <input type="text" id="field1" name="field1" style="
                        width: 100%;
                        padding: 10px 15px;
                        border: 1px solid #e9ecef;
                        border-radius: 4px;
                        font-size: 14px;
                        transition: all 0.3s ease;
                    " placeholder="შეიყვანეთ მონაცემი">
                </div>
                
                <div class="form-group" style="margin-bottom: 15px;">
                    <label for="field2" style="
                        display: block;
                        margin-bottom: 8px;
                        font-weight: 500;
                        color: #495057;
                    ">ველი 2</label>
                    <input type="text" id="field2" name="field2" style="
                        width: 100%;
                        padding: 10px 15px;
                        border: 1px solid #e9ecef;
                        border-radius: 4px;
                        font-size: 14px;
                        transition: all 0.3s ease;
                    " placeholder="შეიყვანეთ მონაცემი">
                </div>
                
                <!-- Row 2 -->
                <div class="form-group" style="margin-bottom: 15px;">
                    <label for="field3" style="
                        display: block;
                        margin-bottom: 8px;
                        font-weight: 500;
                        color: #495057;
                    ">ველი 3</label>
                    <select id="field3" name="field3" style="
                        width: 100%;
                        padding: 10px 15px;
                        border: 1px solid #e9ecef;
                        border-radius: 4px;
                        font-size: 14px;
                        transition: all 0.3s ease;
                    ">
                        <option value="">აირჩიეთ ვარიანტი</option>
                        <option value="option1">ვარიანტი 1</option>
                        <option value="option2">ვარიანტი 2</option>
                        <option value="option3">ვარიანტი 3</option>
                    </select>
                </div>
                
                <div class="form-group" style="margin-bottom: 15px;">
                    <label for="field4" style="
                        display: block;
                        margin-bottom: 8px;
                        font-weight: 500;
                        color: #495057;
                    ">ველი 4</label>
                    <input type="date" id="field4" name="field4" style="
                        width: 100%;
                        padding: 10px 15px;
                        border: 1px solid #e9ecef;
                        border-radius: 4px;
                        font-size: 14px;
                        transition: all 0.3s ease;
                    ">
                </div>
                
                <!-- Row 3 -->
                <div class="form-group" style="margin-bottom: 15px;">
                    <label for="field5" style="
                        display: block;
                        margin-bottom: 8px;
                        font-weight: 500;
                        color: #495057;
                    ">ველი 5</label>
                    <input type="email" id="field5" name="field5" style="
                        width: 100%;
                        padding: 10px 15px;
                        border: 1px solid #e9ecef;
                        border-radius: 4px;
                        font-size: 14px;
                        transition: all 0.3s ease;
                    " placeholder="შეიყვანეთ ელ. ფოსტა">
                </div>
                
                <div class="form-group" style="margin-bottom: 15px;">
                    <label for="field6" style="
                        display: block;
                        margin-bottom: 8px;
                        font-weight: 500;
                        color: #495057;
                    ">ველი 6</label>
                    <input type="tel" id="field6" name="field6" style="
                        width: 100%;
                        padding: 10px 15px;
                        border: 1px solid #e9ecef;
                        border-radius: 4px;
                        font-size: 14px;
                        transition: all 0.3s ease;
                    " placeholder="შეიყვანეთ ტელეფონი">
                </div>
                
                <!-- Row 4 -->
                <div class="form-group" style="margin-bottom: 15px;">
                    <label for="field7" style="
                        display: block;
                        margin-bottom: 8px;
                        font-weight: 500;
                        color: #495057;
                    ">ველი 7</label>
                    <textarea id="field7" name="field7" rows="3" style="
                        width: 100%;
                        padding: 10px 15px;
                        border: 1px solid #e9ecef;
                        border-radius: 4px;
                        font-size: 14px;
                        transition: all 0.3s ease;
                        resize: vertical;
                    " placeholder="შეიყვანეთ ტექსტი"></textarea>
                </div>
                
                <div class="form-group" style="margin-bottom: 15px;">
                    <label for="field8" style="
                        display: block;
                        margin-bottom: 8px;
                        font-weight: 500;
                        color: #495057;
                    ">ველი 8</label>
                    <input type="number" id="field8" name="field8" style="
                        width: 100%;
                        padding: 10px 15px;
                        border: 1px solid #e9ecef;
                        border-radius: 4px;
                        font-size: 14px;
                        transition: all 0.3s ease;
                    " placeholder="შეიყვანეთ რიცხვი">
                </div>
                
                <!-- Row 5 -->
                <div class="form-group" style="margin-bottom: 15px;">
                    <label for="field9" style="
                        display: block;
                        margin-bottom: 8px;
                        font-weight: 500;
                        color: #495057;
                    ">ველი 9</label>
                    <input type="password" id="field9" name="field9" style="
                        width: 100%;
                        padding: 10px 15px;
                        border: 1px solid #e9ecef;
                        border-radius: 4px;
                        font-size: 14px;
                        transition: all 0.3s ease;
                    " placeholder="შეიყვანეთ პაროლი">
                </div>
                
                <div class="form-group" style="margin-bottom: 15px;">
                    <label for="field10" style="
                        display: block;
                        margin-bottom: 8px;
                        font-weight: 500;
                        color: #495057;
                    ">ველი 10</label>
                    <input type="url" id="field10" name="field10" style="
                        width: 100%;
                        padding: 10px 15px;
                        border: 1px solid #e9ecef;
                        border-radius: 4px;
                        font-size: 14px;
                        transition: all 0.3s ease;
                    " placeholder="შეიყვანეთ URL">
                </div>
                
                <!-- Row 6 -->
                <div class="form-group" style="margin-bottom: 15px;">
                    <label for="field11" style="
                        display: block;
                        margin-bottom: 8px;
                        font-weight: 500;
                        color: #495057;
                    ">ველი 11</label>
                    <input type="color" id="field11" name="field11" style="
                        width: 100%;
                        height: 40px;
                        padding: 3px;
                        border: 1px solid #e9ecef;
                        border-radius: 4px;
                        transition: all 0.3s ease;
                    ">
                </div>
                
                <!-- Compact Dropzone Section -->
                <div class="form-group" style="
                    grid-column: 1 / -1;
                    margin-bottom: 15px;
                ">
                    <label style="
                        display: block;
                        margin-bottom: 8px;
                        font-weight: 500;
                        color: #495057;
                    ">ფოტოების ატვირთვა (გადმოათრიეთ ან დააწკაპუნეთ)</label>
                    
                    <div id="compactDropzone" style="
                        border: 2px dashed #793cfb;
                        border-radius: 8px;
                        padding: 15px;
                        text-align: center;
                        background-color: #f8f9fa;
                        min-height: 80px;
                        cursor: pointer;
                        position: relative;
                    ">
                        <div id="dropzoneMessage" style="
                            font-size: 14px;
                            color: #6c757d;
                        ">
                            <i class="fas fa-cloud-upload-alt" style="
                                font-size: 20px;
                                margin-bottom: 5px;
                                display: block;
                                color: #793cfb;
                            "></i>
                            ატვირთეთ ფოტოები
                        </div>
                        <input type="file" id="imageUpload" name="images[]" multiple accept="image/*" style="
                            position: absolute;
                            width: 100%;
                            height: 100%;
                            top: 0;
                            left: 0;
                            opacity: 0;
                            cursor: pointer;
                        ">
                    </div>
                    
                    <div id="imagePreviews" style="
                        display: grid;
                        grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
                        gap: 10px;
                        margin-top: 15px;
                    "></div>
                </div>
                
                <!-- Form Actions -->
                <div class="form-actions" style="
                    grid-column: 1 / -1;
                    display: flex;
                    justify-content: flex-end;
                    gap: 15px;
                    margin-top: 10px;
                ">
                    <button type="reset" id="formReset" style="
                        padding: 10px 20px;
                        background-color: #f8f9fa;
                        border: 1px solid #e9ecef;
                        border-radius: 4px;
                        color: #495057;
                        font-weight: 500;
                        cursor: pointer;
                        transition: all 0.3s ease;
                    ">
                        გასუფთავება
                    </button>
                    <button type="submit" style="
                        padding: 10px 20px;
                        background-color: #793cfb;
                        border: none;
                        border-radius: 4px;
                        color: white;
                        font-weight: 500;
                        cursor: pointer;
                        transition: all 0.3s ease;
                    ">
                        დამატება
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <!-- Responsive Styles -->
    <style>
        @media (max-width: 768px) {
            #dataForm {
                grid-template-columns: 1fr;
            }
            
            .form-actions {
                justify-content: center;
            }
        }
        
        button:hover {
            opacity: 0.9;
        }
        
        .preview-container {
            position: relative;
            border-radius: 6px;
            overflow: hidden;
            height: 100px;
        }
        
        .preview-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .remove-preview {
            position: absolute;
            top: 5px;
            right: 5px;
            background-color: rgba(220, 53, 69, 0.8);
            color: white;
            border: none;
            border-radius: 50%;
            width: 22px;
            height: 22px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 11px;
        }
        
        #compactDropzone:hover {
            background-color: #f0f2f5;
        }
        
        .dropzone-highlight {
            border-color: #793cfb !important;
            background-color: #f0f2f5 !important;
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const dropzone = document.getElementById('compactDropzone');
            const fileInput = document.getElementById('imageUpload');
            const previewContainer = document.getElementById('imagePreviews');
            const dropzoneMessage = document.getElementById('dropzoneMessage');
            const formReset = document.getElementById('formReset');
            
            // Handle drag and drop
            ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
                dropzone.addEventListener(eventName, preventDefaults, false);
            });
            
            function preventDefaults(e) {
                e.preventDefault();
                e.stopPropagation();
            }
            
            ['dragenter', 'dragover'].forEach(eventName => {
                dropzone.addEventListener(eventName, highlight, false);
            });
            
            ['dragleave', 'drop'].forEach(eventName => {
                dropzone.addEventListener(eventName, unhighlight, false);
            });
            
            function highlight() {
                dropzone.classList.add('dropzone-highlight');
            }
            
            function unhighlight() {
                dropzone.classList.remove('dropzone-highlight');
            }
            
            // Handle dropped files
            dropzone.addEventListener('drop', handleDrop, false);
            
            function handleDrop(e) {
                const dt = e.dataTransfer;
                const files = dt.files;
                handleFiles(files);
            }
            
            // Handle file selection
            fileInput.addEventListener('change', function() {
                if (this.files.length) {
                    handleFiles(this.files);
                }
            });
            
            // Handle form reset
            formReset.addEventListener('click', function() {
                previewContainer.innerHTML = '';
                dropzoneMessage.style.display = 'block';
                fileInput.value = '';
            });
            
            // Process selected files
            function handleFiles(files) {
                dropzoneMessage.style.display = 'none';
                
                for (let i = 0; i < files.length; i++) {
                    const file = files[i];
                    if (!file.type.match('image.*')) continue;
                    
                    const reader = new FileReader();
                    
                    reader.onload = function(e) {
                        const previewDiv = document.createElement('div');
                        previewDiv.className = 'preview-container';
                        
                        const img = document.createElement('img');
                        img.src = e.target.result;
                        img.className = 'preview-image';
                        
                        const removeBtn = document.createElement('button');
                        removeBtn.className = 'remove-preview';
                        removeBtn.innerHTML = '<i class="fas fa-times"></i>';
                        removeBtn.onclick = function() {
                            previewDiv.remove();
                            if (previewContainer.children.length === 0) {
                                dropzoneMessage.style.display = 'block';
                            }
                        };
                        
                        previewDiv.appendChild(img);
                        previewDiv.appendChild(removeBtn);
                        previewContainer.appendChild(previewDiv);
                    }
                    
                    reader.readAsDataURL(file);
                }
            }
        });
    </script>

@endsection