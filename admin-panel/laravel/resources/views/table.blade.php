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
            
          
            <!-- Data List Section -->
            <div class="data-list-section" style="
                background-color: white;
                border-radius: 8px;
                box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.05);
                padding: 25px;
            ">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; padding-bottom: 10px; border-bottom: 1px solid #e9ecef;">
                    <h2 class="section-title" style="
                        font-size: 18px;
                        font-weight: 600;
                        margin-bottom: 0;
                        color: #343a40;
                    ">მონაცემთა სია</h2>
                    <button style="
                        padding: 8px 15px;
                        background-color: #793cfb;
                        border: none;
                        border-radius: 4px;
                        color: white;
                        font-size: 14px;
                        cursor: pointer;
                        transition: all 0.3s ease;
                        display: flex;
                        align-items: center;
                        gap: 5px;
                    ">
                        <i class="fas fa-plus"></i>
                   <a href="/admin/form" style="text-decoration:none; color:white;">     ახალი მონაცემი </a>
                    </button>
                </div>
                
                <div class="table-responsive" style="overflow-x: auto;">
                    <table style="
                        width: 100%;
                        border-collapse: collapse;
                    ">
                        <thead>
                            <tr style="
                                background-color: #f8f9fa;
                                border-bottom: 2px solid #e9ecef;
                            ">
                                <th style="
                                    padding: 12px 15px;
                                    text-align: left;
                                    font-weight: 600;
                                ">#</th>
                                <th style="
                                    padding: 12px 15px;
                                    text-align: left;
                                    font-weight: 600;
                                ">ველი 1</th>
                                <th style="
                                    padding: 12px 15px;
                                    text-align: left;
                                    font-weight: 600;
                                ">ველი 2</th>
                                <th style="
                                    padding: 12px 15px;
                                    text-align: left;
                                    font-weight: 600;
                                ">ველი 3</th>
                                <th style="
                                    padding: 12px 15px;
                                    text-align: left;
                                    font-weight: 600;
                                ">მოქმედებები</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr style="
                                border-bottom: 1px solid #e9ecef;
                                transition: all 0.3s ease;
                            ">
                                <td style="padding: 12px 15px;">1</td>
                                <td style="padding: 12px 15px;">მონაცემი 1</td>
                                <td style="padding: 12px 15px;">მონაცემი 2</td>
                                <td style="padding: 12px 15px;">მონაცემი 3</td>
                                <td style="padding: 12px 15px;">
                                    <button style="
                                        padding: 5px 10px;
                                        background-color: #793cfb;
                                        border: none;
                                        border-radius: 4px;
                                        color: white;
                                        font-size: 12px;
                                        cursor: pointer;
                                        margin-right: 5px;
                                        transition: all 0.3s ease;
                                    ">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button style="
                                        padding: 5px 10px;
                                        background-color: #dc3545;
                                        border: none;
                                        border-radius: 4px;
                                        color: white;
                                        font-size: 12px;
                                        cursor: pointer;
                                        transition: all 0.3s ease;
                                    ">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                            <tr style="
                                border-bottom: 1px solid #e9ecef;
                                transition: all 0.3s ease;
                            ">
                                <td style="padding: 12px 15px;">2</td>
                                <td style="padding: 12px 15px;">მონაცემი 4</td>
                                <td style="padding: 12px 15px;">მონაცემი 5</td>
                                <td style="padding: 12px 15px;">მონაცემი 6</td>
                                <td style="padding: 12px 15px;">
                                    <button style="
                                        padding: 5px 10px;
                                        background-color: #793cfb;
                                        border: none;
                                        border-radius: 4px;
                                        color: white;
                                        font-size: 12px;
                                        cursor: pointer;
                                        margin-right: 5px;
                                        transition: all 0.3s ease;
                                    ">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button style="
                                        padding: 5px 10px;
                                        background-color: #dc3545;
                                        border: none;
                                        border-radius: 4px;
                                        color: white;
                                        font-size: 12px;
                                        cursor: pointer;
                                        transition: all 0.3s ease;
                                    ">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                            <tr style="
                                border-bottom: 1px solid #e9ecef;
                                transition: all 0.3s ease;
                            ">
                                <td style="padding: 12px 15px;">3</td>
                                <td style="padding: 12px 15px;">მონაცემი 7</td>
                                <td style="padding: 12px 15px;">მონაცემი 8</td>
                                <td style="padding: 12px 15px;">მონაცემი 9</td>
                                <td style="padding: 12px 15px;">
                                    <button style="
                                        padding: 5px 10px;
                                        background-color: #793cfb;
                                        border: none;
                                        border-radius: 4px;
                                        color: white;
                                        font-size: 12px;
                                        cursor: pointer;
                                        margin-right: 5px;
                                        transition: all 0.3s ease;
                                    ">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button style="
                                        padding: 5px 10px;
                                        background-color: #dc3545;
                                        border: none;
                                        border-radius: 4px;
                                        color: white;
                                        font-size: 12px;
                                        cursor: pointer;
                                        transition: all 0.3s ease;
                                    ">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                
                <!-- Pagination -->
                <div class="pagination" style="
                    display: flex;
                    justify-content: center;
                    margin-top: 20px;
                    gap: 5px;
                ">
                    <button style="
                        padding: 8px 12px;
                        background-color: #f8f9fa;
                        border: 1px solid #e9ecef;
                        border-radius: 4px;
                        cursor: pointer;
                    ">
                        <i class="fas fa-chevron-left"></i>
                    </button>
                    <button style="
                        padding: 8px 12px;
                        background-color: #793cfb;
                        border: none;
                        border-radius: 4px;
                        color: white;
                        cursor: pointer;
                    ">1</button>
                    <button style="
                        padding: 8px 12px;
                        background-color: #f8f9fa;
                        border: 1px solid #e9ecef;
                        border-radius: 4px;
                        cursor: pointer;
                    ">2</button>
                    <button style="
                        padding: 8px 12px;
                        background-color: #f8f9fa;
                        border: 1px solid #e9ecef;
                        border-radius: 4px;
                        cursor: pointer;
                    ">3</button>
                    <button style="
                        padding: 8px 12px;
                        background-color: #f8f9fa;
                        border: 1px solid #e9ecef;
                        border-radius: 4px;
                        cursor: pointer;
                    ">
                        <i class="fas fa-chevron-right"></i>
                    </button>
                </div>
            </div>
            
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
                
                tr:hover {
                    background-color: #f8f9fa;
                }
                
                button:hover {
                    opacity: 0.9;
                }
            </style>
        </div>

@endsection