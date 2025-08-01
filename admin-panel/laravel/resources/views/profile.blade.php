

        <!-- Content -->
      
@extends('layout')
 
@section('title', 'Admin-Panel')
 
@section('content')
      
      
        <div class="content">
            <div class="page-header">
                <h1 class="page-title">პროფილი</h1>
                <div class="breadcrumbs">
                    <a href="#">მთავარი</a>
                    <span>/</span>
                    <span>პროფილი</span>
                </div>
            </div>
            
            <!-- Profile Section -->
            <div class="profile-section" style="
                display: flex;
                flex-direction: column;
                gap: 30px;
                margin-bottom: 30px;
            ">
                <!-- Profile Card -->
                <div class="profile-card" style="
                    background-color: white;
                    border-radius: 8px;
                    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.05);
                    padding: 30px;
                    display: flex;
                    flex-direction: column;
                    align-items: center;
                    text-align: center;
                ">
                    <div class="profile-avatar" style="
                        width: 120px;
                        height: 120px;
                        border-radius: 50%;
                        overflow: hidden;
                        margin-bottom: 20px;
                        border: 5px solid #f3f3f3;
                        position: relative;
                    ">
                        <img src="https://ui-avatars.com/api/?name=ადმინ&background=793cfb&color=fff&size=200" alt="Profile Avatar" style="
                            width: 100%;
                            height: 100%;
                            object-fit: cover;
                        ">
                        <button class="avatar-upload-btn" style="
                            position: absolute;
                            bottom: 0;
                            right: 0;
                            background-color: #793cfb;
                            color: white;
                            border: none;
                            width: 36px;
                            height: 36px;
                            border-radius: 50%;
                            display: flex;
                            align-items: center;
                            justify-content: center;
                            cursor: pointer;
                        ">
                            <i class="fas fa-camera" style="font-size: 14px;"></i>
                        </button>
                    </div>
                    
                    <h2 style="
                        font-size: 24px;
                        margin-bottom: 5px;
                        color: #343a40;
                    ">ადმინისტრატორი</h2>
                    
                    <p style="
                        color: #6c757d;
                        margin-bottom: 20px;
                    ">ადმინისტრატორი</p>
                    
                    <div class="profile-stats" style="
                        display: flex;
                        gap: 20px;
                        margin-bottom: 20px;
                    ">
                        <div class="stat-item">
                            <div class="stat-value" style="
                                font-size: 18px;
                                font-weight: 600;
                                color: #793cfb;
                            ">124</div>
                            <div class="stat-label" style="
                                font-size: 14px;
                                color: #6c757d;
                            ">აპარტამენტი</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-value" style="
                                font-size: 18px;
                                font-weight: 600;
                                color: #793cfb;
                            ">56</div>
                            <div class="stat-label" style="
                                font-size: 14px;
                                color: #6c757d;
                            ">ტურები</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-value" style="
                                font-size: 18px;
                                font-weight: 600;
                                color: #793cfb;
                            ">28</div>
                            <div class="stat-label" style="
                                font-size: 14px;
                                color: #6c757d;
                            ">სასტუმრო</div>
                        </div>
                    </div>
                </div>
                
                <!-- Edit Profile Form -->
                <div class="edit-profile-form" style="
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
                    ">პროფილის რედაქტირება</h2>
                    
                    <form id="profileForm">
                        <div class="form-grid" style="
                            display: grid;
                            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
                            gap: 20px;
                            margin-bottom: 20px;
                        ">
                            <div class="form-group">
                                <label for="firstName" style="
                                    display: block;
                                    font-size: 14px;
                                    color: #6c757d;
                                    margin-bottom: 5px;
                                ">სახელი</label>
                                <input type="text" id="firstName" name="firstName" value="ადმინ" style="
                                    width: 100%;
                                    padding: 10px;
                                    border: 1px solid #e9ecef;
                                    border-radius: 5px;
                                    font-size: 16px;
                                    color: #343a40;
                                ">
                            </div>
                            
                            <div class="form-group">
                                <label for="lastName" style="
                                    display: block;
                                    font-size: 14px;
                                    color: #6c757d;
                                    margin-bottom: 5px;
                                ">გვარი</label>
                                <input type="text" id="lastName" name="lastName" value="ადმინისტრატორი" style="
                                    width: 100%;
                                    padding: 10px;
                                    border: 1px solid #e9ecef;
                                    border-radius: 5px;
                                    font-size: 16px;
                                    color: #343a40;
                                ">
                            </div>
                            
                            <div class="form-group">
                                <label for="email" style="
                                    display: block;
                                    font-size: 14px;
                                    color: #6c757d;
                                    margin-bottom: 5px;
                                ">ელ. ფოსტა</label>
                                <input type="email" id="email" name="email" value="admin@example.com" style="
                                    width: 100%;
                                    padding: 10px;
                                    border: 1px solid #e9ecef;
                                    border-radius: 5px;
                                    font-size: 16px;
                                    color: #343a40;
                                ">
                            </div>
                            
                            <div class="form-group">
                                <label for="phone" style="
                                    display: block;
                                    font-size: 14px;
                                    color: #6c757d;
                                    margin-bottom: 5px;
                                ">ტელეფონი</label>
                                <input type="tel" id="phone" name="phone" value="+995 123 456 789" style="
                                    width: 100%;
                                    padding: 10px;
                                    border: 1px solid #e9ecef;
                                    border-radius: 5px;
                                    font-size: 16px;
                                    color: #343a40;
                                ">
                            </div>
                        </div>
                        
                        <div class="form-actions" style="
                            display: flex;
                            justify-content: flex-end;
                            gap: 15px;
                            margin-top: 20px;
                        ">
                            <button type="button" class="cancel-btn" style="
                                background-color: #f8f9fa;
                                color: #6c757d;
                                border: 1px solid #e9ecef;
                                padding: 10px 20px;
                                border-radius: 5px;
                                cursor: pointer;
                                font-size: 14px;
                                transition: all 0.3s ease;
                            ">
                                გაუქმება
                            </button>
                            <button type="submit" class="save-btn" style="
                                background-color: #793cfb;
                                color: white;
                                border: none;
                                padding: 10px 20px;
                                border-radius: 5px;
                                cursor: pointer;
                                font-size: 14px;
                                transition: all 0.3s ease;
                            ">
                                <i class="fas fa-save" style="margin-right: 5px;"></i> შენახვა
                            </button>
                        </div>
                    </form>
                </div>
                
                <!-- Password Change Form -->
                <div class="password-change-form" style="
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
                    ">პაროლის შეცვლა</h2>
                    
                    <form id="passwordForm">
                        <div class="form-grid" style="
                            display: grid;
                            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
                            gap: 20px;
                            margin-bottom: 20px;
                        ">
                            <div class="form-group">
                                <label for="currentPassword" style="
                                    display: block;
                                    font-size: 14px;
                                    color: #6c757d;
                                    margin-bottom: 5px;
                                ">მიმდინარე პაროლი</label>
                                <input type="password" id="currentPassword" name="currentPassword" style="
                                    width: 100%;
                                    padding: 10px;
                                    border: 1px solid #e9ecef;
                                    border-radius: 5px;
                                    font-size: 16px;
                                    color: #343a40;
                                ">
                            </div>
                            
                            <div class="form-group">
                                <label for="newPassword" style="
                                    display: block;
                                    font-size: 14px;
                                    color: #6c757d;
                                    margin-bottom: 5px;
                                ">ახალი პაროლი</label>
                                <input type="password" id="newPassword" name="newPassword" style="
                                    width: 100%;
                                    padding: 10px;
                                    border: 1px solid #e9ecef;
                                    border-radius: 5px;
                                    font-size: 16px;
                                    color: #343a40;
                                ">
                            </div>
                            
                            <div class="form-group">
                                <label for="confirmPassword" style="
                                    display: block;
                                    font-size: 14px;
                                    color: #6c757d;
                                    margin-bottom: 5px;
                                ">გაიმეორეთ პაროლი</label>
                                <input type="password" id="confirmPassword" name="confirmPassword" style="
                                    width: 100%;
                                    padding: 10px;
                                    border: 1px solid #e9ecef;
                                    border-radius: 5px;
                                    font-size: 16px;
                                    color: #343a40;
                                ">
                            </div>
                        </div>
                        
                        <div class="form-actions" style="
                            display: flex;
                            justify-content: flex-end;
                            gap: 15px;
                            margin-top: 20px;
                        ">
                            <button type="button" class="cancel-btn" style="
                                background-color: #f8f9fa;
                                color: #6c757d;
                                border: 1px solid #e9ecef;
                                padding: 10px 20px;
                                border-radius: 5px;
                                cursor: pointer;
                                font-size: 14px;
                                transition: all 0.3s ease;
                            ">
                                გაუქმება
                            </button>
                            <button type="submit" class="save-btn" style="
                                background-color: #793cfb;
                                color: white;
                                border: none;
                                padding: 10px 20px;
                                border-radius: 5px;
                                cursor: pointer;
                                font-size: 14px;
                                transition: all 0.3s ease;
                            ">
                                <i class="fas fa-key" style="margin-right: 5px;"></i> პაროლის შეცვლა
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- Hover Effects -->
            <style>
                .avatar-upload-btn:hover {
                    background-color: #5a2bc2;
                    transform: scale(1.1);
                }
                
                .cancel-btn:hover {
                    background-color: #e9ecef;
                }
                
                .save-btn:hover {
                    background-color: #5a2bc2;
                    transform: translateY(-2px);
                }
                
                input:focus {
                    border-color: #793cfb !important;
                    outline: none;
                    box-shadow: 0 0 0 3px rgba(121, 60, 251, 0.1);
                }
            </style>
        </div>

     @endsection