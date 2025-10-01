<div>
    <style>
        /* Enhanced Card Container */
        .card-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 24px;
            padding: 24px;
            max-width: 1400px;
            margin: 0 auto;
        }
        
        /* Modern Card Design */
        .card {
            position: relative;
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            border: 1px solid rgba(255, 255, 255, 0.1);
            height: 280px;
        }
        
        .card:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
            border-color: rgba(59, 130, 246, 0.3);
        }
        
        /* Card Image with Gradient Overlay */
        .card-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: all 0.5s ease;
            filter: brightness(0.95);
        }
        
        .card:hover .card-image {
            transform: scale(1.15);
            filter: brightness(1.05);
        }
        
        /* Enhanced Overlay */
        .card-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, 
                rgba(59, 130, 246, 0.85) 0%, 
                rgba(139, 92, 246, 0.85) 100%);
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            align-items: center;
            padding: 24px;
            opacity: 0;
            transform: translateY(20px);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }
        
        .card:hover .card-overlay {
            opacity: 1;
            transform: translateY(0);
        }
        
        /* Card Title */
        .card-title {
            font-size: 1.5rem;
            font-weight: 700;
            text-align: center;
            margin-bottom: 16px;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
            line-height: 1.3;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        
        /* Enhanced Card Actions */
        .card-actions {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            justify-content: center;
            width: 100%;
        }
        
        /* Modern Action Buttons */
        .action-btn {
            padding: 10px 20px;
            border: 2px solid transparent;
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            color: white;
            font-weight: 600;
            font-size: 0.875rem;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 6px;
            text-decoration: none;
            min-width: 120px;
            justify-content: center;
        }
        
        .action-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
        }
        
        /* Button Variants */
        .show-more {
            background: linear-gradient(135deg, #10b981, #059669);
            border-color: rgba(16, 185, 129, 0.3);
        }
        
        .show-more:hover {
            background: linear-gradient(135deg, #059669, #047857);
            border-color: #10b981;
        }
        
        .edit {
            background: linear-gradient(135deg, #3b82f6, #2563eb);
            border-color: rgba(59, 130, 246, 0.3);
        }
        
        .edit:hover {
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            border-color: #3b82f6;
        }
        
        .delete {
            background: linear-gradient(135deg, #ef4444, #dc2626);
            border-color: rgba(239, 68, 68, 0.3);
        }
        
        .delete:hover {
            background: linear-gradient(135deg, #dc2626, #b91c1c);
            border-color: #ef4444;
        }
        
        /* Badge for Book Status */
        .card-badge {
            position: absolute;
            top: 16px;
            right: 16px;
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: white;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            z-index: 10;
            box-shadow: 0 4px 12px rgba(245, 158, 11, 0.3);
        }
        
        .badge-available {
            background: linear-gradient(135deg, #10b981, #059669);
        }
        
        .badge-borrowed {
            background: linear-gradient(135deg, #f59e0b, #d97706);
        }
        
        .badge-unavailable {
            background: linear-gradient(135deg, #6b7280, #4b5563);
        }
        
        /* Loading Skeleton */
        .card-skeleton {
            background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%);
            background-size: 200% 100%;
            animation: loading 1.5s infinite;
            border-radius: 20px;
            height: 280px;
        }
        
        @keyframes loading {
            0% {
                background-position: 200% 0;
            }
            100% {
                background-position: -200% 0;
            }
        }
        
        /* Empty State */
        .card-empty {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 40px;
            text-align: center;
            background: white;
            border-radius: 20px;
            border: 2px dashed #e5e7eb;
        }
        
        .empty-icon {
            font-size: 3rem;
            color: #9ca3af;
            margin-bottom: 16px;
        }
        
        .empty-text {
            font-size: 1.125rem;
            color: #6b7280;
            margin-bottom: 8px;
        }
        
        .empty-subtext {
            font-size: 0.875rem;
            color: #9ca3af;
        }
        
        /* Responsive Design */
        @media (max-width: 768px) {
            .card-container {
                grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
                gap: 16px;
                padding: 16px;
            }
            
            .card {
                height: 240px;
            }
            
            .card-title {
                font-size: 1.25rem;
            }
            
            .card-actions {
                flex-direction: column;
                gap: 8px;
            }
            
            .action-btn {
                min-width: 100%;
                padding: 12px 16px;
            }
        }
        
        @media (max-width: 480px) {
            .card-container {
                grid-template-columns: 1fr;
            }
            
            .card {
                height: 220px;
            }
            
            .card-overlay {
                padding: 16px;
            }
        }
        
        /* Dark Mode Support */
        @media (prefers-color-scheme: dark) {
            .card {
                background: #1f2937;
                border-color: #374151;
            }
            
            .card-skeleton {
                background: linear-gradient(90deg, #374151 25%, #4b5563 50%, #374151 75%);
            }
        }
        
        /* Focus States for Accessibility */
        .action-btn:focus {
            outline: 2px solid #3b82f6;
            outline-offset: 2px;
        }
        
        /* Print Styles */
        @media print {
            .card {
                break-inside: avoid;
                box-shadow: none;
                border: 1px solid #e5e7eb;
            }
            
            .card-overlay {
                position: relative;
                opacity: 1;
                background: none;
                color: black;
            }
            
            .action-btn {
                display: none;
            }
        }
    </style>
</div>