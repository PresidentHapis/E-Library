<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="icon" type="image/png" href="{{ asset('cover_img/call-of.png') }}">
    <title>{{ $title }}</title>
    
    <style>
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(-20px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
        
        .fade-in {
            animation: fadeIn 0.6s ease-out forwards;
        }
        
        .slide-in {
            animation: slideIn 0.6s ease-out forwards;
        }
        
        .gradient-text {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
    </style>
</head>
<body class="bg-white">
    <div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-md w-full space-y-8 fade-in">
            <!-- Header Section -->
            <div class="text-center">
                <div class="mx-auto w-20 h-20 bg-gradient-to-r from-green-500 to-blue-500 rounded-2xl shadow-lg flex items-center justify-center mb-4">
                    <i class="fas fa-user-plus text-2xl text-white"></i>
                </div>
                <h1 class="text-3xl font-bold text-gray-800 mb-2">
                    Buat Akun Baru
                </h1>
                <p class="text-gray-600">
                    Daftarkan diri Anda untuk mulai menjelajahi perpustakaan digital
                </p>
            </div>

            <!-- Register Form -->
            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-8 slide-in" style="animation-delay: 0.2s;">
                <form action="/register" method="POST" class="space-y-6">
                    @csrf
                    
                    <!-- Error Messages -->
                    @if ($errors->any())
                    <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl slide-in">
                        <div class="flex items-center mb-2">
                            <i class="fas fa-exclamation-triangle mr-3"></i>
                            <span class="font-medium">Perhatikan error berikut:</span>
                        </div>
                        <ul class="list-disc list-inside space-y-1 text-sm">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    <!-- Name Field -->
                    <div class="space-y-2">
                            <i class="fas fa-user text-green-500 mr-2"></i>
                            Nama Lengkap
                            <span class="text-red-500 ml-1">*</span>
                        </label>
                        <div class="relative">
                            <input 
                                type="text" 
                                name="name" 
                                class="w-full border border-gray-300 rounded-xl px-4 py-3 pl-11 focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-200"
                                placeholder="Masukkan nama lengkap Anda"
                                required
                                value="{{ old('name') }}"
                            >
                           
                        </div>
                    </div>

                    <!-- Email Field -->
                    <div class="space-y-2">
                            <i class="fas fa-envelope text-blue-500 mr-2"></i>
                            Alamat Email
                            <span class="text-red-500 ml-1">*</span>
                        </label>
                        <div class="relative">
                            <input 
                                type="email" 
                                name="email" 
                                class="w-full border border-gray-300 rounded-xl px-4 py-3 pl-11 focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-200"
                                placeholder="contoh@email.com"
                                required
                                value="{{ old('email') }}"
                            >
                           
                        </div>
                    </div>

                    <!-- Password Field -->
                    <div class="space-y-2">
                        <label class="block text-sm font-semibold text-gray-700  items-center">
                            <i class="fas fa-lock text-purple-500 mr-2"></i>
                            Kata Sandi
                            <span class="text-red-500 ml-1">*</span>
                        </label>
                        <div class="relative">
                            <input 
                                type="password" 
                                name="password" 
                                id="password"
                                class="w-full border border-gray-300 rounded-xl px-4 py-3 pl-11 pr-11 focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-200"
                                placeholder="Buat kata sandi yang kuat"
                                required
                                oninput="checkPasswordStrength()"
                            >
                           
                            <button type="button" onclick="togglePassword('password')" class="absolute inset-y-0 right-0 pr-3 flex items-center">
                                <i id="eye-icon-password" class="fas fa-eye text-gray-400 hover:text-green-500 transition-colors duration-200"></i>
                            </button>
                        </div>
                        
                        <!-- Password Strength Meter -->
                        <div class="mt-2">
                            <div class="flex space-x-1 mb-1">
                                <div id="strength-1" class="h-1 flex-1 bg-gray-200 rounded-full transition-all duration-300"></div>
                                <div id="strength-2" class="h-1 flex-1 bg-gray-200 rounded-full transition-all duration-300"></div>
                                <div id="strength-3" class="h-1 flex-1 bg-gray-200 rounded-full transition-all duration-300"></div>
                                <div id="strength-4" class="h-1 flex-1 bg-gray-200 rounded-full transition-all duration-300"></div>
                            </div>
                            <p id="strength-text" class="text-xs text-gray-500">Kekuatan kata sandi</p>
                        </div>
                    </div>

                    <!-- Confirm Password Field -->
                    <div class="space-y-2">
                            <i class="fas fa-lock text-orange-500 mr-2"></i>
                            Konfirmasi Kata Sandi
                            <span class="text-red-500 ml-1">*</span>
                        </label>
                        <div class="relative">
                            <input 
                                type="password" 
                                name="password_confirmation" 
                                id="password_confirmation"
                                class="w-full border border-gray-300 rounded-xl px-4 py-3 pl-11 pr-11 focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-200"
                                placeholder="Ulangi kata sandi Anda"
                                required
                                oninput="checkPasswordMatch()"
                            >
                            
                            <button type="button" onclick="togglePassword('password_confirmation')" class="absolute inset-y-0 right-0 pr-3 flex items-center">
                                <i id="eye-icon-confirmation" class="fas fa-eye text-gray-400 hover:text-green-500 transition-colors duration-200"></i>
                            </button>
                        </div>
                        <p id="match-text" class="text-xs text-gray-500 mt-1"></p>
                    </div>

                    <!-- Terms Agreement -->
                    <div class="flex items-start space-x-3">
                        <input 
                            type="checkbox" 
                            name="terms" 
                            id="terms"
                            class="w-4 h-4 text-green-600 rounded focus:ring-green-500 mt-1"
                            required
                        >
                        <label for="terms" class="text-sm text-gray-600">
                            Saya menyetujui 
                            <a href="#" class="text-green-600 hover:text-green-500 font-medium">Syarat & Ketentuan</a> 
                            dan 
                            <a href="#" class="text-green-600 hover:text-green-500 font-medium">Kebijakan Privasi</a>
                            <span class="text-red-500 ml-1">*</span>
                        </label>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="w-full bg-gradient-to-r from-green-500 to-blue-500 text-white py-3 px-4 rounded-xl hover:from-green-600 hover:to-blue-600 transform hover:scale-105 transition-all duration-200 font-semibold shadow-lg hover:shadow-xl flex items-center justify-center group">
                        <i class="fas fa-user-plus mr-2 group-hover:scale-110 transition-transform duration-200"></i>
                        Daftar Sekarang
                    </button>

                    <!-- Divider -->
                    <div class="relative flex items-center py-4">
                        <div class="flex-grow border-t border-gray-300"></div>
                        <span class="flex-shrink mx-4 text-gray-400 text-sm">atau</span>
                        <div class="flex-grow border-t border-gray-300"></div>
                    </div>

                    <!-- Login Link -->
                    <div class="text-center">
                        <p class="text-gray-600">
                            Sudah punya akun?
                            <a href="{{ Route('login') }}" class="text-green-600 hover:text-green-500 font-semibold ml-1 transition-colors duration-200 group">
                                Masuk di sini
                                <i class="fas fa-arrow-right ml-1 group-hover:translate-x-1 transition-transform duration-200"></i>
                            </a>
                        </p>
                    </div>
                </form>
            </div>

            <!-- Footer -->
            <div class="text-center text-gray-500 text-sm fade-in" style="animation-delay: 0.4s;">
                <p>© {{ date('Y') }} Perpustakaan Digital. All rights reserved.</p>
            </div>
        </div>
    </div>

    <script>
        // Toggle password visibility
        function togglePassword(fieldId) {
            const passwordInput = document.getElementById(fieldId);
            const eyeIcon = document.getElementById(`eye-icon-${fieldId === 'password' ? 'password' : 'confirmation'}`);
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                eyeIcon.classList.remove('fa-eye');
                eyeIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                eyeIcon.classList.remove('fa-eye-slash');
                eyeIcon.classList.add('fa-eye');
            }
        }

        // Check password strength
        function checkPasswordStrength() {
            const password = document.getElementById('password').value;
            const strengthBars = [
                document.getElementById('strength-1'),
                document.getElementById('strength-2'),
                document.getElementById('strength-3'),
                document.getElementById('strength-4')
            ];
            const strengthText = document.getElementById('strength-text');
            
            let strength = 0;
            let text = '';
            let color = '';
            
            // Check password criteria
            if (password.length >= 8) strength++;
            if (password.match(/[a-z]/) && password.match(/[A-Z]/)) strength++;
            if (password.match(/\d/)) strength++;
            if (password.match(/[^a-zA-Z\d]/)) strength++;
            
            // Update strength bars
            strengthBars.forEach((bar, index) => {
                if (index < strength) {
                    if (strength === 1) {
                        bar.style.backgroundColor = '#ef4444'; // red
                        color = 'text-red-500';
                        text = 'Lemah';
                    } else if (strength === 2) {
                        bar.style.backgroundColor = '#f59e0b'; // yellow
                        color = 'text-yellow-500';
                        text = 'Cukup';
                    } else if (strength === 3) {
                        bar.style.backgroundColor = '#10b981'; // green
                        color = 'text-green-500';
                        text = 'Kuat';
                    } else if (strength === 4) {
                        bar.style.backgroundColor = '#059669'; // dark green
                        color = 'text-green-600';
                        text = 'Sangat Kuat';
                    }
                } else {
                    bar.style.backgroundColor = '#e5e7eb'; // gray
                }
            });
            
            strengthText.className = `text-xs ${color} font-medium`;
            strengthText.textContent = `Kekuatan kata sandi: ${text}`;
        }

        // Check password match
        function checkPasswordMatch() {
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('password_confirmation').value;
            const matchText = document.getElementById('match-text');
            
            if (confirmPassword === '') {
                matchText.textContent = '';
                matchText.className = 'text-xs text-gray-500 mt-1';
            } else if (password === confirmPassword) {
                matchText.textContent = '✓ Kata sandi cocok';
                matchText.className = 'text-xs text-green-500 font-medium mt-1';
            } else {
                matchText.textContent = '✗ Kata sandi tidak cocok';
                matchText.className = 'text-xs text-red-500 font-medium mt-1';
            }
        }

        // Add focus effects to form inputs
        document.querySelectorAll('input').forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.classList.add('ring-2', 'ring-green-200', 'border-green-500');
            });
            
            input.addEventListener('blur', function() {
                this.parentElement.classList.remove('ring-2', 'ring-green-200', 'border-green-500');
            });
        });

        // Form submission loading state
        document.querySelector('form').addEventListener('submit', function(e) {
            const submitButton = this.querySelector('button[type="submit"]');
            const originalText = submitButton.innerHTML;
            
            submitButton.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Mendaftarkan...';
            submitButton.disabled = true;
            
            // Re-enable button after 3 seconds (in case of error)
            setTimeout(() => {
                submitButton.innerHTML = originalText;
                submitButton.disabled = false;
            }, 3000);
        });

        // Initialize password strength on page load if there's existing value
        document.addEventListener('DOMContentLoaded', function() {
            const passwordField = document.getElementById('password');
            if (passwordField.value) {
                checkPasswordStrength();
                checkPasswordMatch();
            }
        });
    </script>
</body>
</html>