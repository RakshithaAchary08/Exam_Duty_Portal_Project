 :root {
            --primary-color: #4361ee;
            --secondary-color: #3f37c9;
            --success-color: #4cc9f0;
            --danger-color: #f72585;
            --warning-color: #f8961e;
            --info-color: #4895ef;
            --light-color: #f8f9fa;
            --dark-color: #212529;
            --border-radius: 8px;
            --box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            --transition: all 0.3s ease;
        }
        
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #e4e8f0 100%);
            margin: 0;
            padding: 20px;
            min-height: 100vh;
            color: #333;
            line-height: 1.6;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        
        .container {
            max-width: 900px;
            width: 100%;
            margin: 30px auto;
            background: #fff;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            overflow: hidden;
            animation: fadeInUp 0.5s ease-out;
        }
        
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .progress-bar {
            display: flex;
            background: #f8f9fa;
            padding: 20px 0;
            position: relative;
            border-bottom: 1px solid #e9ecef;
        }
        
        .step {
            flex: 1;
            text-align: center;
            position: relative;
            z-index: 1;
        }
        
        .step-number {
            width: 40px;
            height: 40px;
            background: #e9ecef;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #6c757d;
            font-weight: bold;
            transition: var(--transition);
            position: relative;
            z-index: 2;
            border: 3px solid #fff;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        .step.active .step-number {
            background: var(--primary-color);
            color: white;
            box-shadow: 0 0 0 4px rgba(67, 97, 238, 0.2);
        }
        
        .step.completed .step-number {
            background: var(--success-color);
            color: white;
        }
        
        .step-title {
            margin-top: 10px;
            font-size: 14px;
            color: #6c757d;
            font-weight: 500;
            transition: var(--transition);
        }
        
        .step.active .step-title {
            color: var(--primary-color);
            font-weight: 600;
        }
        
        .step.completed .step-title {
            color: var(--success-color);
        }
        
        .step:not(:last-child)::after {
            content: '';
            position: absolute;
            top: 20px;
            left: calc(50% + 20px);
            right: calc(-50% + 20px);
            height: 3px;
            background: #e9ecef;
            z-index: 0;
            transition: var(--transition);
        }
        
        .step.completed:not(:last-child)::after {
            background: var(--success-color);
        }
        
        .form-step {
            padding: 40px;
            display: none;
            animation: fadeIn 0.5s ease;
        }
        
        @keyframes fadeIn {
            from { opacity: 0.5; }
            to { opacity: 1; }
        }
        
        .form-step.active {
            display: block;
        }
        
        h2 {
            text-align: center;
            margin-bottom: 30px;
            color: #2c3e50;
            font-size: 28px;
            font-weight: 600;
            position: relative;
            padding-bottom: 15px;
        }
        
        h2::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 3px;
            background: var(--primary-color);
            border-radius: 3px;
        }
        
        .form-group {
            margin-bottom: 25px;
        }
        
        label {
            display: block;
            margin-bottom: 10px;
            font-weight: 500;
            color: #495057;
            font-size: 15px;
        }
        
        label.required::after {
            content: " *";
            color: var(--danger-color);
        }
        
        input:not([type="file"]), select {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ced4da;
            border-radius: var(--border-radius);
            font-size: 15px;
            transition: var(--transition);
            background-color: #f8f9fa;
        }
        
        input:not([type="file"]):focus, select:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.2);
            outline: none;
            background-color: #fff;
        }
        
        .row {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }
        
        .row > div {
            flex: 1;
            min-width: 200px;
        }
        
        .upload-container {
            border: 1px solid #ced4da;
            border-radius: var(--border-radius);
            padding: 12px 15px;
            text-align: center;
            cursor: pointer;
            background: #f8f9fa;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }
        
        .upload-container:hover {
            background: #fff;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.2);
            transform: none;
        }
        
        .upload-container:active {
            transform: translateY(1px);
            box-shadow: inset 0 1px 3px rgba(0,0,0,0.2);
        }
        
        .upload-icon {
            font-size: 20px;
            color: var(--primary-color);
            margin-bottom: 5px;
            transition: all 0.3s ease;
        }
        
        .upload-container:hover .upload-icon {
            transform: scale(1.05);
            color: var(--secondary-color);
        }
        
        .upload-text {
            font-weight: 500;
            margin-bottom: 0;
            color: #6c757d;
            font-size: 14px;
            transition: all 0.3s ease;
        }
        
        .upload-container:hover .upload-text {
            color: var(--primary-color);
        }
        
        .file-name {
            font-size: 13px;
            color: #555;
            margin-top: 8px;
            padding: 6px 10px;
            background: #e9ecef;
            border-radius: 4px;
            display: inline-block;
            max-width: 100%;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        
        .upload-container.has-file {
            border-color: var(--success-color);
            background: rgba(76, 201, 240, 0.08);
        }
        
        .upload-container.has-file .upload-icon {
            color: var(--success-color);
        }
        
        .upload-container.has-file .upload-text {
            color: var(--success-color);
        }
        
        .btn-group {
            display: flex;
            justify-content: space-between;
            margin-top: 40px;
            gap: 15px;
            width: 100%;
        }
        
        .btn-group button {
            flex: 1;
            min-width: 120px;
            padding: 12px 20px;
            border-radius: var(--border-radius);
            font-size: 15px;
            font-weight: 500;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            cursor: pointer;
            border: none;
            text-align: center;
        }
        
        .btn-prev {
            background: #6c757d;
            color: white;
            order: 1;
        }
        
        .btn-next {
            background: var(--primary-color);
            color: white;
            order: 2;
        }
        
        .btn-submit {
            background: var(--success-color);
            color: white;
            order: 3;
            flex: 2;
        }
        
        .btn-otp {
            background: var(--warning-color);
            color: white;
            padding: 10px 15px;
            white-space: nowrap;
            min-width: auto;
            flex-shrink: 0;
            border-radius: var(--border-radius);
        }
        .btn-otp.send-btn {
            background: var(--primary-color);
        }
        .btn-otp.verify-btn {
            background: #28a745;
        }
        
        button:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        
        button:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }
        
        button i {
            font-size: 14px;
        }
        
        .otp-group {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }
        .otp-group input {
            flex-grow: 1;
        }

        .hidden {
            display: none !important;
        }
        
        .error-message {
            color: var(--danger-color);
            font-size: 13px;
            margin-top: 5px;
            display: none;
        }
        
        .input-error {
            border-color: var(--danger-color) !important;
        }
        
        .success-message {
            color: var(--success-color);
            font-size: 14px;
            margin-top: 10px;
            text-align: center;
            font-weight: 500;
        }
        
        .otp-timer {
            font-size: 13px;
            color: #6c757d;
            margin-top: 5px;
            text-align: right;
        }

        .custom-modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 1000;
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.3s ease, visibility 0.3s ease;
        }
        .custom-modal-overlay.active {
            opacity: 1;
            visibility: visible;
        }
        .custom-modal-content {
            background-color: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: var(--box-shadow);
            text-align: center;
            max-width: 400px;
            width: 90%;
            transform: translateY(-20px);
            opacity: 0;
            transition: transform 0.3s ease, opacity 0.3s ease;
        }
        .custom-modal-overlay.active .custom-modal-content {
            transform: translateY(0);
            opacity: 1;
        }
        .custom-modal-content h3 {
            margin-bottom: 15px;
            color: var(--dark-color);
        }
        .custom-modal-content p {
            margin-bottom: 20px;
            color: #555;
            line-height: 1.5;
        }
        .custom-modal-content button {
            padding: 10px 20px;
            background-color: var(--primary-color);
            color: white;
            border: none;
            border-radius: var(--border-radius);
            cursor: pointer;
            font-size: 16px;
            transition: background-color 0.3s ease;
        }
        .custom-modal-content button:hover {
            background-color: var(--secondary-color);
        }

        .edit-mode-indicator {
            background-color: var(--warning-color);
            color: white;
            padding: 10px;
            text-align: center;
            margin-bottom: 20px;
            border-radius: var(--border-radius);
        }

        .document-note {
            font-size: 12px;
            color: #6c757d;
            margin-top: 5px;
            font-style: italic;
        }

        /* Bank Details Styles */
        .bank-details-container {
            margin-top: 15px;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 8px;
            border: 1px solid #e9ecef;
        }
        .bank-detail-row {
            display: flex;
            margin-bottom: 8px;
        }
        .bank-detail-label {
            font-weight: 500;
            min-width: 80px;
            color: #495057;
        }
        .bank-detail-value {
            color: #212529;
        }

        @media (max-width: 768px) {
            body {
                padding: 10px;
                align-items: flex-start;
            }
            .container {
                margin: 15px auto;
                border-radius: 0;
            }
            
            .form-step {
                padding: 25px;
            }
            
            .row {
                flex-direction: column;
                gap: 15px;
            }
            
            .btn-group {
                flex-direction: column;
            }
            
            .btn-group button {
                width: 100%;
                order: initial;
            }
            
            .btn-submit {
                order: 3;
            }
            
            .step-title {
                font-size: 12px;
            }
            
            .step-number {
                width: 35px;
                height: 35px;
            }
            
            .otp-group {
                flex-direction: column;
                align-items: stretch;
            }
            
            .otp-group button {
                width: 100%;
                margin-top: 10px;
                margin-left: 0;
            }
            
            .upload-container {
                padding: 15px;
            }
            
            .upload-icon {
                font-size: 18px;
            }
            .upload-text {
                font-size: 13px;
            }
        }
        
        .form-step[data-step="1"] .btn-group {
            justify-content: flex-end;
        }
        
        .form-step[data-step="5"] .btn-submit {
            flex: 3;
            font-size: 16px;
            padding: 14px 20px;
        } 