

        <!-- Content -->
      @extends('layout')
 
@section('title', 'Admin-Panel')
 
@section('content')
      
      
        <div class="content">
            <div class="page-header">
                <h1 class="page-title">სამართავი დაფა</h1>
                <div class="breadcrumbs">
                    <a href="#">მთავარი</a>
                    <span>/</span>
                    <span>სამართავი დაფა</span>
                </div>
            </div>
            
            <!-- Dashboard Cards -->
            <div class="dashboard-cards" style="
                display: grid;
                grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
                gap: 20px;
                margin-bottom: 30px;
            ">
                <!-- მთავარი ქარდები -->
                <div class="dashboard-card" style="
                    background-color: white;
                    border-radius: 8px;
                    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.05);
                    transition: all 0.3s ease;
                    display: flex;
                    flex-direction: column;
                    overflow: hidden;
                ">
                    <div class="card-icon" style="
                        padding: 20px;
                        background-color: rgba(121, 60, 251, 0.1);
                        color: #793cfb;
                        font-size: 24px;
                        text-align: center;
                    ">
                        <i class="fas fa-building"></i>
                    </div>
                    <div class="card-content" style="
                        padding: 20px;
                        text-align: center;
                        flex: 1;
                    ">
                        <h3 class="card-value" style="
                            font-size: 32px;
                            font-weight: 700;
                            margin-bottom: 5px;
                            color: #343a40;
                        ">124</h3>
                        <p class="card-title" style="
                            color: #6c757d;
                            font-size: 16px;
                            margin: 0;
                        ">აპარტამენტები</p>
                    </div>
                    <div class="card-footer" style="
                        padding: 15px 20px;
                        border-top: 1px solid #e9ecef;
                        text-align: center;
                    ">
                        <a href="#" class="card-link" style="
                            display: inline-flex;
                            align-items: center;
                            gap: 5px;
                            color: #793cfb;
                            text-decoration: none;
                            font-size: 14px;
                            font-weight: 500;
                            transition: all 0.3s ease;
                        ">
                            ნახეთ სია <i class="fas fa-arrow-right" style="font-size: 12px;"></i>
                        </a>
                    </div>
                </div>
                
                <div class="dashboard-card" style="
                    background-color: white;
                    border-radius: 8px;
                    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.05);
                    transition: all 0.3s ease;
                    display: flex;
                    flex-direction: column;
                    overflow: hidden;
                ">
                    <div class="card-icon" style="
                        padding: 20px;
                        background-color: rgba(121, 60, 251, 0.1);
                        color: #793cfb;
                        font-size: 24px;
                        text-align: center;
                    ">
                        <i class="fas fa-umbrella-beach"></i>
                    </div>
                    <div class="card-content" style="
                        padding: 20px;
                        text-align: center;
                        flex: 1;
                    ">
                        <h3 class="card-value" style="
                            font-size: 32px;
                            font-weight: 700;
                            margin-bottom: 5px;
                            color: #343a40;
                        ">56</h3>
                        <p class="card-title" style="
                            color: #6c757d;
                            font-size: 16px;
                            margin: 0;
                        ">ტურები</p>
                    </div>
                    <div class="card-footer" style="
                        padding: 15px 20px;
                        border-top: 1px solid #e9ecef;
                        text-align: center;
                    ">
                        <a href="#" class="card-link" style="
                            display: inline-flex;
                            align-items: center;
                            gap: 5px;
                            color: #793cfb;
                            text-decoration: none;
                            font-size: 14px;
                            font-weight: 500;
                            transition: all 0.3s ease;
                        ">
                            ნახეთ სია <i class="fas fa-arrow-right" style="font-size: 12px;"></i>
                        </a>
                    </div>
                </div>
                
                <div class="dashboard-card" style="
                    background-color: white;
                    border-radius: 8px;
                    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.05);
                    transition: all 0.3s ease;
                    display: flex;
                    flex-direction: column;
                    overflow: hidden;
                ">
                    <div class="card-icon" style="
                        padding: 20px;
                        background-color: rgba(121, 60, 251, 0.1);
                        color: #793cfb;
                        font-size: 24px;
                        text-align: center;
                    ">
                        <i class="fas fa-hotel"></i>
                    </div>
                    <div class="card-content" style="
                        padding: 20px;
                        text-align: center;
                        flex: 1;
                    ">
                        <h3 class="card-value" style="
                            font-size: 32px;
                            font-weight: 700;
                            margin-bottom: 5px;
                            color: #343a40;
                        ">28</h3>
                        <p class="card-title" style="
                            color: #6c757d;
                            font-size: 16px;
                            margin: 0;
                        ">სასტუმროები</p>
                    </div>
                    <div class="card-footer" style="
                        padding: 15px 20px;
                        border-top: 1px solid #e9ecef;
                        text-align: center;
                    ">
                        <a href="#" class="card-link" style="
                            display: inline-flex;
                            align-items: center;
                            gap: 5px;
                            color: #793cfb;
                            text-decoration: none;
                            font-size: 14px;
                            font-weight: 500;
                            transition: all 0.3s ease;
                        ">
                            ნახეთ სია <i class="fas fa-arrow-right" style="font-size: 12px;"></i>
                        </a>
                    </div>
                </div>
                
                <div class="dashboard-card" style="
                    background-color: white;
                    border-radius: 8px;
                    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.05);
                    transition: all 0.3s ease;
                    display: flex;
                    flex-direction: column;
                    overflow: hidden;
                ">
                    <div class="card-icon" style="
                        padding: 20px;
                        background-color: rgba(121, 60, 251, 0.1);
                        color: #793cfb;
                        font-size: 24px;
                        text-align: center;
                    ">
                        <i class="fas fa-map-marked-alt"></i>
                    </div>
                    <div class="card-content" style="
                        padding: 20px;
                        text-align: center;
                        flex: 1;
                    ">
                        <h3 class="card-value" style="
                            font-size: 32px;
                            font-weight: 700;
                            margin-bottom: 5px;
                            color: #343a40;
                        ">42</h3>
                        <p class="card-title" style="
                            color: #6c757d;
                            font-size: 16px;
                            margin: 0;
                        ">მიწები</p>
                    </div>
                    <div class="card-footer" style="
                        padding: 15px 20px;
                        border-top: 1px solid #e9ecef;
                        text-align: center;
                    ">
                        <a href="#" class="card-link" style="
                            display: inline-flex;
                            align-items: center;
                            gap: 5px;
                            color: #793cfb;
                            text-decoration: none;
                            font-size: 14px;
                            font-weight: 500;
                            transition: all 0.3s ease;
                        ">
                            ნახეთ სია <i class="fas fa-arrow-right" style="font-size: 12px;"></i>
                        </a>
                    </div>
                </div>
                
                <div class="dashboard-card" style="
                    background-color: white;
                    border-radius: 8px;
                    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.05);
                    transition: all 0.3s ease;
                    display: flex;
                    flex-direction: column;
                    overflow: hidden;
                ">
                    <div class="card-icon" style="
                        padding: 20px;
                        background-color: rgba(121, 60, 251, 0.1);
                        color: #793cfb;
                        font-size: 24px;
                        text-align: center;
                    ">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="card-content" style="
                        padding: 20px;
                        text-align: center;
                        flex: 1;
                    ">
                        <h3 class="card-value" style="
                            font-size: 32px;
                            font-weight: 700;
                            margin-bottom: 5px;
                            color: #343a40;
                        ">87</h3>
                        <p class="card-title" style="
                            color: #6c757d;
                            font-size: 16px;
                            margin: 0;
                        ">მეპატრონეები</p>
                    </div>
                    <div class="card-footer" style="
                        padding: 15px 20px;
                        border-top: 1px solid #e9ecef;
                        text-align: center;
                    ">
                        <a href="#" class="card-link" style="
                            display: inline-flex;
                            align-items: center;
                            gap: 5px;
                            color: #793cfb;
                            text-decoration: none;
                            font-size: 14px;
                            font-weight: 500;
                            transition: all 0.3s ease;
                        ">
                            ნახეთ სია <i class="fas fa-arrow-right" style="font-size: 12px;"></i>
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Secondary Cards Section -->
            <div class="dashboard-section" style="
                background-color: white;
                border-radius: 8px;
                box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.05);
                padding: 20px;
                margin-bottom: 30px;
            ">
                <h2 class="section-title" style="
                    font-size: 18px;
                    font-weight: 600;
                    margin-bottom: 20px;
                    color: #343a40;
                    padding-bottom: 10px;
                    border-bottom: 1px solid #e9ecef;
                ">სწრაფი ლინკები</h2>
                
                <div class="secondary-cards" style="
                    display: grid;
                    grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
                    gap: 15px;
                ">
                    <a href="#" class="secondary-card" style="
                        background-color: #f8f9fa;
                        border-radius: 8px;
                        padding: 15px;
                        text-align: center;
                        text-decoration: none;
                        color: #495057;
                        transition: all 0.3s ease;
                        border: 1px solid #e9ecef;
                    ">
                        <div class="card-icon" style="
                            color: #793cfb;
                            font-size: 24px;
                            margin-bottom: 10px;
                        ">
                            <i class="fas fa-building"></i>
                        </div>
                        <h3 style="
                            font-size: 16px;
                            margin: 0;
                        ">აპარტამენტები</h3>
                    </a>
                    
                    <a href="#" class="secondary-card" style="
                        background-color: #f8f9fa;
                        border-radius: 8px;
                        padding: 15px;
                        text-align: center;
                        text-decoration: none;
                        color: #495057;
                        transition: all 0.3s ease;
                        border: 1px solid #e9ecef;
                    ">
                        <div class="card-icon" style="
                            color: #793cfb;
                            font-size: 24px;
                            margin-bottom: 10px;
                        ">
                            <i class="fas fa-hotel"></i>
                        </div>
                        <h3 style="
                            font-size: 16px;
                            margin: 0;
                        ">სასტუმროები</h3>
                    </a>
                    
                    <a href="#" class="secondary-card" style="
                        background-color: #f8f9fa;
                        border-radius: 8px;
                        padding: 15px;
                        text-align: center;
                        text-decoration: none;
                        color: #495057;
                        transition: all 0.3s ease;
                        border: 1px solid #e9ecef;
                    ">
                        <div class="card-icon" style="
                            color: #793cfb;
                            font-size: 24px;
                            margin-bottom: 10px;
                        ">
                            <i class="fas fa-map-marked-alt"></i>
                        </div>
                        <h3 style="
                            font-size: 16px;
                            margin: 0;
                        ">მიწები</h3>
                    </a>
                    
                    <a href="#" class="secondary-card" style="
                        background-color: #f8f9fa;
                        border-radius: 8px;
                        padding: 15px;
                        text-align: center;
                        text-decoration: none;
                        color: #495057;
                        transition: all 0.3s ease;
                        border: 1px solid #e9ecef;
                    ">
                        <div class="card-icon" style="
                            color: #793cfb;
                            font-size: 24px;
                            margin-bottom: 10px;
                        ">
                            <i class="fas fa-umbrella-beach"></i>
                        </div>
                        <h3 style="
                            font-size: 16px;
                            margin: 0;
                        ">ტურები</h3>
                    </a>
                </div>
            </div>
            
            <!-- Hover Effects -->
            <style>
                .dashboard-card:hover {
                    transform: translateY(-5px);
                    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.1);
                }
                
                .card-link:hover {
                    color: #5a2bc2;
                    text-decoration: underline;
                }
                
                .secondary-card:hover {
                    background-color: rgba(121, 60, 251, 0.05);
                    border-color: #793cfb;
                    transform: translateY(-3px);
                }
                
                @media (max-width: 992px) {
                    .dashboard-cards {
                        grid-template-columns: repeat(2, 1fr);
                    }
                }
                
                @media (max-width: 576px) {
                    .dashboard-cards {
                        grid-template-columns: 1fr;
                    }
                }
            </style>
        </div>

       @endsection