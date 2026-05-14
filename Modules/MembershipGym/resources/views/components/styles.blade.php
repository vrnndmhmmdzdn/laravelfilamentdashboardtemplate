
<style>
.member-card {
    background: linear-gradient(135deg, #ff6b35 0%, #f7931e 100%);
    border-radius: 20px;
    box-shadow: 0 10px 30px rgba(255, 107, 53, 0.3);
    color: white;
    overflow: hidden;
    transition: all 0.3s ease;
    max-width: 400px;
    margin: 0 auto;
}

.member-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 20px 40px rgba(255, 107, 53, 0.4);
}

.card-header {
    padding: 2rem;
    text-align: center;
    position: relative;
}

.card-body {
    background: white;
    color: #333;
    padding: 2rem;
    border-radius: 20px 20px 0 0;
    margin-top: -20px;
}

.member-avatar {
    width: 80px;
    height: 80px;
    background: rgba(255, 255, 255, 0.2);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 1rem;
    backdrop-filter: blur(10px);
}

.package-badge {
    position: absolute;
    top: 1rem;
    right: 1rem;
    background: rgba(255, 255, 255, 0.2);
    padding: 0.5rem 1rem;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 600;
    backdrop-filter: blur(10px);
}

.stats-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1rem;
    margin: 1.5rem 0;
}

.stat-item {
    text-align: center;
    padding: 1rem;
    background: #f8f9fa;
    border-radius: 12px;
}

.stat-value {
    font-size: 1.5rem;
    font-weight: 700;
    color: #ff6b35;
}

.stat-label {
    font-size: 0.8rem;
    color: #666;
    margin-top: 0.25rem;
}

.progress-section {
    margin: 1.5rem 0;
}

.progress-bar {
    height: 8px;
    background: #e9ecef;
    border-radius: 4px;
    overflow: hidden;
}

.progress-fill {
    height: 100%;
    background: linear-gradient(90deg, #ff6b35, #f7931e);
    border-radius: 4px;
    transition: width 0.3s ease;
}

.qr-section {
    text-align: center;
    margin-top: 1.5rem;
}

.qr-code {
    background: white;
    padding: 1rem;
    border-radius: 12px;
    display: inline-block;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

.back-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    background: linear-gradient(135deg, #ff6b35, #f7931e);
    color: white;
    border: none;
    padding: 0.875rem 1.5rem;
    border-radius: 12px;
    font-weight: 600;
    font-size: 0.95rem;
    cursor: pointer;
    transition: all 0.3s ease;
    text-decoration: none;
    box-shadow: 0 4px 12px rgba(255, 107, 53, 0.2);
    width: 100%;
    max-width: 400px;
}

.back-button:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(255, 107, 53, 0.3);
    color: white;
}

.back-button:active {
    transform: translateY(0);
}

.back-button-wrapper {
    margin-bottom: 1.5rem;
    display: flex;
    justify-content: center;
}

/* Responsive adjustments */
@media (max-width: 640px) {
    .back-button {
        padding: 0.75rem 1.25rem;
        font-size: 0.9rem;
        width: 100%;
        max-width: none;
    }
    
    .back-button-wrapper {
        margin-bottom: 1.25rem;
    }
    
    .card-header {
        padding: 1.5rem;
    }
    
    .card-body {
        padding: 1.5rem;
    }
    
    .stat-value {
        font-size: 1.25rem;
    }
    
    .stat-item {
        padding: 0.75rem;
    }
}
.scanner-container {
                background: white;
                border: 2px solid #f3f4f6;
                border-radius: 20px;
                padding: 2rem;
                box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            }
            
            .camera-container {
                position: relative;
                background: #000;
                border-radius: 15px;
                overflow: hidden;
                box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            }
            
            .scanner-overlay {
                position: absolute;
                top: 50%;
                left: 50%;
                transform: translate(-50%, -50%);
                width: 250px;
                height: 250px;
                border: 3px solid #ff7e5f;
                border-radius: 15px;
                z-index: 10;
            }
            
            .scanner-overlay::before {
                content: '';
                position: absolute;
                top: -3px;
                left: -3px;
                right: -3px;
                bottom: -3px;
                border: 3px solid rgba(255, 126, 95, 0.3);
                border-radius: 15px;
                animation: pulse 2s infinite;
            }
            
            @keyframes pulse {
                0% { transform: scale(1); opacity: 1; }
                50% { transform: scale(1.05); opacity: 0.7; }
                100% { transform: scale(1); opacity: 1; }
            }
            
            .scan-button {
                background: linear-gradient(135deg, #ff7e5f 0%, #feb47b 100%);
                border: none;
                border-radius: 50px;
                padding: 1rem 2rem;
                color: white;
                font-weight: 600;
                font-size: 1.1rem;
                cursor: pointer;
                transition: all 0.3s ease;
                box-shadow: 0 8px 20px rgba(255, 126, 95, 0.4);
            }
            
            .scan-button:hover {
                transform: translateY(-2px);
                box-shadow: 0 12px 25px rgba(255, 126, 95, 0.5);
            }
            
            .scan-button:disabled {
                opacity: 0.6;
                cursor: not-allowed;
                transform: none;
            }
            
            .member-card-preview {
                background: linear-gradient(135deg, #ff7e5f 0%, #feb47b 100%);
                border-radius: 15px;
                padding: 1.5rem;
                color: white;
                box-shadow: 0 10px 30px rgba(255, 126, 95, 0.3);
            }
            
            .confirmation-modal {
                background: rgba(0, 0, 0, 0.8);
                backdrop-filter: blur(10px);
            }
            
            .modal-content {
                background: white;
                border-radius: 20px;
                box-shadow: 0 25px 50px rgba(0, 0, 0, 0.25);
                max-width: 500px;
                width: 90%;
            }
            
            .success-animation {
                animation: successPulse 0.6s ease-out;
            }
            
            @keyframes successPulse {
                0% { transform: scale(0.8); opacity: 0; }
                50% { transform: scale(1.05); }
                100% { transform: scale(1); opacity: 1; }
            }
</style>