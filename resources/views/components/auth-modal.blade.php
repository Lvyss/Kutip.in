{{-- MODAL LOGIN/REGISTER --}}
<div id="authModalBackdrop" class="fixed inset-0 bg-black/50 z-[9998] hidden" onclick="hideAuthModal()"></div>

<div id="authModal" class="fixed top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 z-[9999] hidden w-[90%] max-w-md">
    <div class="bg-white rounded-2xl shadow-2xl overflow-hidden border border-gray-200">
        
        {{-- Modal Header with Tabs --}}
        <div class="border-b border-gray-200">
            <div class="flex">
                <button id="loginTabBtn" 
                        class="flex-1 py-4 text-center font-semibold border-b-2 border-transparent transition-all tab-active"
                        onclick="switchTab('login')">
                    Login
                </button>
                <button id="registerTabBtn" 
                        class="flex-1 py-4 text-center font-semibold text-gray-500 border-b-2 border-transparent transition-all"
                        onclick="switchTab('register')">
                    Register
                </button>
            </div>
        </div>
        
        {{-- Modal Content --}}
        <div class="p-6">
            
            {{-- LOGIN FORM --}}
            <form id="loginForm" method="POST" action="{{ route('login') }}" class="space-y-4">
                @csrf
                
                <div>
                    <label for="loginEmail" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                    <input type="email" 
                           id="loginEmail" 
                           name="email" 
                           required
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#a2916d] focus:border-transparent transition">
                    @error('email')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label for="loginPassword" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                    <input type="password" 
                           id="loginPassword" 
                           name="password" 
                           required
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#a2916d] focus:border-transparent transition">
                    @error('password')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <div class="flex items-center justify-between">
                    <label class="flex items-center">
                        <input type="checkbox" name="remember" class="rounded border-gray-300 text-[#a2916d] focus:ring-[#a2916d]">
                        <span class="ml-2 text-sm text-gray-600">Remember me</span>
                    </label>
                </div>
                
                <button type="submit" 
                        class="w-full py-3 bg-gradient-to-r from-[#a2916d] to-[#8a7955] text-white font-semibold rounded-lg hover:shadow-lg hover:shadow-[#a2916d]/50 transition-all transform hover:-translate-y-0.5 duration-300">
                    <i class="fas fa-sign-in-alt mr-2"></i>Login
                </button>
            </form>
            
            {{-- REGISTER FORM --}}
            <form id="registerForm" method="POST" action="{{ route('register') }}" class="space-y-4 hidden">
                @csrf
                
                <div>
                    <label for="registerUsername" class="block text-sm font-medium text-gray-700 mb-1">Username</label>
                    <input type="text" 
                           id="registerUsername" 
                           name="username" 
                           required
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#a2916d] focus:border-transparent transition">
                    @error('username')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label for="registerEmail" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                    <input type="email" 
                           id="registerEmail" 
                           name="email" 
                           required
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#a2916d] focus:border-transparent transition">
                    @error('email')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label for="registerPassword" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                    <input type="password" 
                           id="registerPassword" 
                           name="password" 
                           required
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#a2916d] focus:border-transparent transition">
                    @error('password')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label for="registerPasswordConfirmation" class="block text-sm font-medium text-gray-700 mb-1">Confirm Password</label>
                    <input type="password" 
                           id="registerPasswordConfirmation" 
                           name="password_confirmation" 
                           required
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#a2916d] focus:border-transparent transition">
                </div>
                
                <div class="text-sm text-gray-600">
                    <label class="flex items-start">
                        <input type="checkbox" required class="mt-1 rounded border-gray-300 text-[#a2916d] focus:ring-[#a2916d]">
                        <span class="ml-2">I agree to the <a href="#" class="text-[#a2916d] hover:text-[#5f533a] hover:underline transition-colors">Terms & Conditions</a></span>
                    </label>
                </div>
                
                <button type="submit" 
                        class="w-full py-3 bg-gradient-to-r from-[#5f533a] to-[#a2916d] text-white font-semibold rounded-lg hover:shadow-lg hover:shadow-[#a2916d]/50 transition-all transform hover:-translate-y-0.5 duration-300">
                    <i class="fas fa-user-plus mr-2"></i>Create Account
                </button>
            </form>
            

            
        </div>
    </div>
</div>

<script>
    // Modal Functions
    function showAuthModal(tab = 'login') {
        document.getElementById('authModalBackdrop').classList.remove('hidden');
        document.getElementById('authModal').classList.remove('hidden');
        document.body.style.overflow = 'hidden';
        
        if (tab) {
            switchTab(tab);
        }
    }
    
    function hideAuthModal() {
        document.getElementById('authModalBackdrop').classList.add('hidden');
        document.getElementById('authModal').classList.add('hidden');
        document.body.style.overflow = 'auto';
        
        // Reset forms
        resetForms();
    }
    
    function switchTab(tab) {
        const loginTabBtn = document.getElementById('loginTabBtn');
        const registerTabBtn = document.getElementById('registerTabBtn');
        const loginForm = document.getElementById('loginForm');
        const registerForm = document.getElementById('registerForm');
        
        const activeClass = 'text-gray-800 border-[#a2916d]';
        const inactiveClass = 'text-gray-500 border-transparent';

        if (tab === 'login') {
            // Active login tab
            loginTabBtn.classList.add(...activeClass.split(' '));
            loginTabBtn.classList.remove(...inactiveClass.split(' '));
            
            registerTabBtn.classList.remove(...activeClass.split(' '));
            registerTabBtn.classList.add(...inactiveClass.split(' '));
            
            // Show login form
            loginForm.classList.remove('hidden');
            registerForm.classList.add('hidden');
            
        } else {
            // Active register tab
            registerTabBtn.classList.add(...activeClass.split(' '));
            registerTabBtn.classList.remove(...inactiveClass.split(' '));
            
            loginTabBtn.classList.remove(...activeClass.split(' '));
            loginTabBtn.classList.add(...inactiveClass.split(' '));
            
            // Show register form
            registerForm.classList.remove('hidden');
            loginForm.classList.add('hidden');
        }
    }
    
    function resetForms() {
        // Reset form inputs
        document.getElementById('loginForm').reset();
        document.getElementById('registerForm').reset();
        
        // Clear error messages
        document.querySelectorAll('.text-red-500').forEach(el => el.remove());
        document.querySelectorAll('input').forEach(input => {
             input.classList.remove('border-red-500');
             input.classList.add('border-gray-300');
        });
        
        // Switch back to login tab
        switchTab('login');
    }
    
    // Close modal with ESC key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') hideAuthModal();
    });
    
    // Prevent form submission from closing modal (handle with AJAX)
    document.getElementById('loginForm')?.addEventListener('submit', function(e) {
        e.preventDefault();
        handleLogin(this);
    });
    
    document.getElementById('registerForm')?.addEventListener('submit', function(e) {
        e.preventDefault();
        handleRegister(this);
    });
    

async function handleLogin(form) {
    // Clear previous errors
    showFormErrors(form, {});

    const formData = new FormData(form);
    const submitBtn = form.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    
    // Show loading
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Logging in...';
    submitBtn.disabled = true;
    
    try {
        const response = await fetch(form.action, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: formData
        });
        
        const data = await response.json();
        
        // Cek jika user banned (status 403 Forbidden)
        if (response.status === 403) {
            // Tampilkan pesan banned spesifik
            const bannedMessage = data.errors?.email?.[0] || 
                                 data.message || 
                                 'Your account has been banned.';
            
            // Clear semua error sebelumnya
            showFormErrors(form, {});
            
            // Tampilkan pesan banned di atas email field
            const emailInput = form.querySelector('[name="email"]');
            if (emailInput) {
                emailInput.classList.remove('border-gray-300');
                emailInput.classList.add('border-red-500');
                
                const errorDiv = document.createElement('div');
                errorDiv.className = 'mb-4 p-3 bg-red-50 border border-red-200 rounded-lg text-red-700';
                errorDiv.innerHTML = `
                    <div class="flex items-start">
                        <i class="fas fa-ban mt-0.5 mr-2"></i>
                        <div>
                            <p class="font-medium">Account Banned</p>
                            <p class="text-sm">${bannedMessage}</p>
                            <p class="text-xs mt-1">Please contact administrator for more information.</p>
                        </div>
                    </div>
                `;
                
                // Insert setelah email field atau di atas form
                const emailContainer = emailInput.closest('div');
                emailContainer.parentNode.insertBefore(errorDiv, emailContainer);
            }
            
            showErrorMessage(bannedMessage);
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
            return;
        }
        
        // Laravel Validation Errors (Status 422)
        if (response.status === 422 || data.errors) {
            showFormErrors(form, data.errors || data.message);
            showErrorMessage(data.message || 'Invalid login credentials.');
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
        } else if (data.success) {
            showSuccessMessage(data.message || 'Login successful!');
            
            setTimeout(() => {
                // Use redirect_url from server if available
                if (data.redirect_url) {
                    window.location.href = data.redirect_url;
                } else {
                    // Fallback to user dashboard
                    window.location.href = '{{ route("user.dashboard") }}';
                }
            }, 1000);
        } else {
            // General failure not caught by 422
            showErrorMessage(data.message || 'Authentication failed. Please check your credentials.');
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
        }

    } catch (error) {
        console.error('Login error:', error);
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
        showErrorMessage('Network error. Please try again.');
    }
}

// AJAX Register - PERBAIKAN DENGAN SEMUA PESAN DALAM BAHASA INGGRIS
async function handleRegister(form) {
    // Clear previous errors
    showFormErrors(form, {});

    const formData = new FormData(form);
    const submitBtn = form.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    
    // Show loading
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Creating account...';
    submitBtn.disabled = true;
    
    try {
        const response = await fetch(form.action, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: formData
        });
        
        const data = await response.json();
        
        // Laravel Validation Errors (Status 422) or server-side failure
        if (response.status === 422 || data.errors) {
            showFormErrors(form, data.errors || data.message);
            showErrorMessage('Registration failed due to validation errors.');
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
        } else if (data.success) {
            // Registration success - REDIRECT TO USER DASHBOARD
            showSuccessMessage(data.message || 'Account created successfully! Redirecting...');
            
            // Wait 1.5 seconds, then redirect to user dashboard
            setTimeout(() => {
                // Default redirect to user dashboard for new user
                window.location.href = '{{ route("user.dashboard") }}';
            }, 1500);
            
        } else {
             // General failure not caught by 422
            showErrorMessage(data.message || 'Registration failed. Please try again.');
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
        }
        
    } catch (error) {
        console.error('Register error:', error);
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
        showErrorMessage('Network error. Please try again.');
    }
}

// Utility functions
function showErrorMessage(message) {
    const messageDiv = document.createElement('div');
    messageDiv.className = 'fixed top-4 right-4 bg-red-500 text-white px-4 py-3 rounded-lg shadow-lg z-[10000]';
    messageDiv.innerHTML = `<i class="fas fa-exclamation-circle mr-2"></i>${message}`;
    
    document.body.appendChild(messageDiv);
    
    // Remove after 3 seconds
    setTimeout(() => {
        messageDiv.remove();
    }, 4000);
}
function showFormErrors(form, errors) {
    // Clear previous errors - termasuk error banned khusus
    form.querySelectorAll('.text-red-500').forEach(el => el.remove());
    form.querySelectorAll('input').forEach(input => {
        input.classList.remove('border-red-500');
        input.classList.add('border-gray-300');
    });
    
    // Hapus container error banned jika ada
    const bannedError = form.querySelector('.bg-red-50.border-red-200');
    if (bannedError) {
        bannedError.remove();
    }
    
    // Jika tidak ada error, return
    if (!errors || Object.keys(errors).length === 0) {
        return;
    }
    
    // Handle case where errors is a string (general error message)
    if (typeof errors === 'string') {
        // Cek jika error mengandung kata "banned"
        if (errors.toLowerCase().includes('banned')) {
            showBannedMessage(form, errors);
        } else {
            showErrorMessage(errors);
        }
        return;
    }

    // Handle Laravel validation error object
    Object.keys(errors).forEach(field => {
        const input = form.querySelector(`[name="${field}"]`);
        if (input) {
            input.classList.remove('border-gray-300');
            input.classList.add('border-red-500');
            
            const errorDiv = document.createElement('p');
            errorDiv.className = 'text-red-500 text-xs mt-1';
            errorDiv.textContent = errors[field][0];
            
            input.parentNode.appendChild(errorDiv);
        }
    });
}

// Fungsi khusus untuk menampilkan pesan banned
function showBannedMessage(form, message) {
    // Tampilkan pesan banned di atas form
    const formContainer = form.closest('.p-6');
    
    const bannedDiv = document.createElement('div');
    bannedDiv.className = 'mb-4 p-4 bg-red-50 border border-red-200 rounded-lg';
    bannedDiv.innerHTML = `
        <div class="flex items-start">
            <div class="flex-shrink-0">
                <i class="fas fa-ban text-red-500 text-lg mt-0.5"></i>
            </div>
            <div class="ml-3">
                <h3 class="text-sm font-medium text-red-800">Account Suspended</h3>
                <div class="mt-1 text-sm text-red-700">
                    <p>${message}</p>
                    <p class="text-xs mt-2">
                        <i class="fas fa-info-circle mr-1"></i>
                        Please contact the administrator if you believe this is a mistake.
                    </p>
                </div>
            </div>
        </div>
    `;
    
    // Insert di awal form
    formContainer.insertBefore(bannedDiv, formContainer.firstChild);
    
    // Juga tampilkan sebagai toast notification
    showErrorMessage(message);
}
    function showSuccessMessage(message) {
        // Create success message
        const messageDiv = document.createElement('div');
        messageDiv.className = 'fixed top-4 right-4 bg-green-500 text-white px-4 py-3 rounded-lg shadow-lg z-[10000]';
        messageDiv.innerHTML = `<i class="fas fa-check-circle mr-2"></i>${message}`;
        
        document.body.appendChild(messageDiv);
        
        // Remove after 3 seconds
        setTimeout(() => {
            messageDiv.remove();
        }, 3000);
    }
    
    // Global function to open modal from anywhere
    window.showAuthModal = showAuthModal;
    window.hideAuthModal = hideAuthModal;
</script>

<style>
    /* Tab animation */
    .tab-active {
        color: #1f2937 !important; /* Text color dark gray */
        border-bottom-color: #a2916d !important; /* Active indicator color */
        transition: all 0.3s ease;
    }
    
    /* Modal animation */
    #authModal {
        animation: modalSlideIn 0.3s ease-out;
    }
    
    @keyframes modalSlideIn {
        from {
            opacity: 0;
            transform: translate(-50%, -45%);
        }
        to {
            opacity: 1;
            transform: translate(-50%, -50%);
        }
    }
    
    /* Loading spinner */
    .fa-spinner {
        animation: spin 1s linear infinite;
    }
    
    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }
</style>