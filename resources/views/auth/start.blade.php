@extends('layouts.user')
@section('title', 'ابدأ الاستخدام - تسجيل')
@section('content')

<!-- intl-tel-input CSS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.19/css/intlTelInput.css"/>

<style>
.container-form {
    background: #f9fafb;
    max-width: 400px;
    margin: 4rem auto 6rem auto;
    padding: 36px 32px;
    border-radius: 14px;
    box-shadow: 0 2px 12px rgba(90,147,107,0.1);
    text-align: center;
    box-sizing: border-box;
}
.page-title {
    color: #245339;
    font-weight: 700;
    font-size: 1.9rem;
    margin-bottom: 28px;
}

.success-message {
    background: #d4edda;
    color: #155724;
    border: 1px solid #c3e6cb;
    font-weight: 600;
    border-radius: 10px;
    padding: 16px 24px;
    margin-bottom: 26px;
    text-align: center;
    box-sizing: border-box;
}

.info-message {
    background: #d1ecf1;
    color: #0c5460;
    border: 1px solid #bee5eb;
    font-weight: 600;
    border-radius: 10px;
    padding: 16px 24px;
    margin-bottom: 26px;
    text-align: center;
    box-sizing: border-box;
}

.error-list {
    background: #fdecea;
    color: #d63333;
    font-weight: 600;
    border-radius: 10px;
    padding: 16px 24px;
    margin-bottom: 26px;
    text-align: right;
    box-sizing: border-box;
}

.error-list ul {
    padding-left: 14px;
    margin: 0;
    list-style-type: disc;
}

.form-group {
    margin-bottom: 20px;
    text-align: right;
}

.form-label {
    display: block;
    margin-bottom: 8px;
    color: #245339;
    font-weight: 600;
}

.form-control {
    width: 100%;
    padding: 12px 16px;
    border: 2px solid #e0e0e0;
    border-radius: 8px;
    font-size: 1rem;
    transition: border-color 0.3s;
    box-sizing: border-box;
    direction: rtl;
}

.form-control:focus {
    outline: none;
    border-color: #5A936B;
}

.input-field {
    display: none;
}

.input-field.active {
    display: block;
}

.btn-primary {
    background-color: #5A936B;
    color: #fff !important;
    border: none;
    border-radius: 10px;
    font-weight: 700;
    font-size: 1.15rem;
    padding: 14px 0;
    width: 100%;
    cursor: pointer;
    transition: background-color 0.3s ease;
    box-sizing: border-box;
}

.btn-primary:hover, .btn-primary:focus {
    background-color: #3f704b;
    outline: none;
}

.survey-hero-bg {
  position: relative; background: #5A936B;
  min-height: 180px;
  display: flex; align-items: center; justify-content: center;
  flex-direction: column; overflow: hidden;
}
.survey-hero-content {
  z-index:2; position:relative; color:#fff; text-align:center;
  max-width:700px; padding: 33px 19px 11px 19px;
  display: flex; flex-direction: column; align-items: center; justify-content: center;
}
.survey-hero-logo {
  background: #fff; border-radius: 99px; margin-bottom: 7px;
  display: flex; align-items: center; justify-content: center;
  box-shadow: 0 3px 22px rgba(90,147,107,0.10);
}
.survey-hero-logo img { width:80px; border-radius:13px; object-fit:cover; }
.survey-hero-title {
  font-size: 1.5rem; font-weight:800; letter-spacing:0.5px; color: #eafbdf; margin-top: 0.2rem; margin-bottom: 0.2rem;
}
.survey-hero-desc {
  font-size: .96rem; color: #f5faef; margin-bottom: 0.4rem; font-weight: 500;
}
.survey-wave {
  position: absolute; bottom: -2px; left:0; right:0; width:100%; height:38px; z-index:1;
}

/* intl-tel-input Custom Styles */
.iti {
    width: 100%;
    direction: ltr;
    display: block;
}

.iti__flag-container {
    position: absolute;
    right: auto;
    left: 0;
    top: 0;
    bottom: 0;
}

.form-control[type="tel"] {
    width: 100% !important;
    padding-left: 90px !important;
    padding-right: 16px !important;
    direction: ltr !important;
    text-align: left !important;
    box-sizing: border-box;
}

/* Fix for RTL layout */
html[dir="rtl"] .iti__flag-container {
    left: 0;
    right: auto;
}

html[dir="rtl"] .form-control[type="tel"] {
    padding-left: 90px !important;
    padding-right: 16px !important;
}

.iti__selected-flag {
    padding: 0 8px 0 8px;
}

.iti--separate-dial-code .iti__selected-flag {
    background-color: #f0f0f0;
    padding: 0 0 0 8px;
}

.iti--separate-dial-code .iti__selected-dial-code {
    margin-left: 6px;
    margin-right: 0;
}

.iti input[type="tel"] {
    padding-left: 90px !important;
}

.iti__country-list {
    direction: ltr;
    text-align: left;
    max-height: 200px;
    overflow-y: auto;
}

.phone-error {
    color: #d63333;
    font-size: 0.875rem;
    margin-top: 6px;
    text-align: right;
    display: none;
}

.phone-error.show {
    display: block;
}

@media (max-width:600px){
  .survey-hero-content{padding:11vw 2vw 5vw 2vw;}
  .survey-hero-logo {width:38px;height:38px;}
  .survey-hero-title{font-size:.96rem;}
  .survey-wave{height:18px;}
}
</style>

<div class="survey-hero-bg">
  <div class="survey-hero-content">
      <div class="survey-hero-logo">
          <img src="{{ asset('images/logo-b3rsk.jpg') }}" alt="شعار منصة بعرسك" />
      </div>
      <div class="survey-hero-desc">
        اضغط ارسال و سوف يتم ارسال رمز التحقق الي بريدك الاكتروني أو عبر الواتساب لضمان عمليه تسجيل ناجحة
      </div>
  </div>
  <svg class="survey-wave" viewBox="0 0 1440 38" fill="none" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none"><path d="M0 10C324 40 701 19 1072 6C1277 -6 1385 23 1440 13V38H0V10Z" fill="#fff"/></svg>
</div>

<div class="container-form">
    <h1 class="page-title">تسجيل الدخول</h1>

    {{-- ✅ عرض رسائل النجاح --}}
    @if (session('success'))
    <div class="success-message" role="alert">
        {{ session('success') }}
    </div>
    @endif

    {{-- ✅ عرض رسائل المعلومات --}}
    @if (session('info'))
    <div class="info-message" role="alert">
        {{ session('info') }}
    </div>
    @endif

    {{-- ✅ عرض رسائل الأخطاء --}}
    @if ($errors->any())
    <div class="error-list" role="alert">
        <ul class="mb-0 ps-4">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    @php
        $settings = $settings ?? [];
        $emailEnabled = isset($settings['otp_email_enabled'])
            ? (bool)$settings['otp_email_enabled']
            : true;
        $whatsappEnabled = isset($settings['otp_whatsapp_enabled'])
            ? (bool)$settings['otp_whatsapp_enabled']
            : false;
    @endphp

    <form method="POST" action="{{ route('auth.sendOtp', [], false) }}" id="otpForm">
        @csrf

        {{-- ✅ الحالتين متفعّلين: نعرض الـ select --}}
        @if($emailEnabled && $whatsappEnabled)
            <div class="form-group">
                <label class="form-label">اختر وسيلة إرسال كود التفعيل:</label>
                <select name="otp_method" id="otp_method" class="form-control" required>
                    <option value="">-- اختر الطريقة --</option>
                    <option value="email" {{ old('otp_method') == 'email' ? 'selected' : '' }}>البريد الإلكتروني</option>
                    <option value="whatsapp" {{ old('otp_method') == 'whatsapp' ? 'selected' : '' }}>واتساب</option>
                </select>
            </div>

            {{-- حقل البريد --}}
            <div class="form-group input-field" id="emailField">
                <label class="form-label">البريد الإلكتروني:</label>
                <input type="email" name="email" class="form-control" 
                       placeholder="example@domain.com" 
                       value="{{ old('email', session('regemail')) }}">
            </div>

            {{-- حقل الهاتف مع Country Code --}}
            <div class="form-group input-field" id="phoneField">
                <label class="form-label">رقم الهاتف:</label>
               <input type="tel" 
                       id="phone" 
                       name="phone_display" 
                       class="form-control" 
                        placeholder="50 123 4567"
                        value="{{ old('phone_display', session('regphone_display')) }}">
                <input type="hidden" name="phone" id="phone_full" value="{{ session('regphone') }}">
                <div id="phone_error" class="phone-error"></div>
            </div>

        {{-- ✅ بريد فقط --}}
        @elseif($emailEnabled)
            <p style="margin-bottom:16px; color: #245339; font-weight: 600;">
                سيتم إرسال رمز التحقق عبر البريد الإلكتروني المسجّل.
            </p>
            <input type="hidden" name="otp_method" value="email">
            
            <div class="form-group">
                <label class="form-label">البريد الإلكتروني:</label>
                <input type="email" name="email" class="form-control" 
                       placeholder="example@domain.com" 
                       value="{{ session('regemail') }}" required>
            </div>

        {{-- ✅ واتساب فقط --}}
        @elseif($whatsappEnabled)
            <p style="margin-bottom:16px; color: #245339; font-weight: 600;">
                سيتم إرسال رمز التحقق عبر الواتساب على رقم جوالك.
            </p>
            <input type="hidden" name="otp_method" value="whatsapp">
            
            <div class="form-group">
                <label class="form-label">رقم الهاتف:</label>
                <input type="tel" 
                       id="phone" 
                       name="phone_display" 
                       class="form-control" 
                       placeholder="01012345678" 
                       value="{{ session('regphone_display') }}" 
                       required>
                <input type="hidden" name="phone" id="phone_full" value="{{ session('regphone') }}">
                <div id="phone_error" class="phone-error"></div>
            </div>

        {{-- ❌ ولا واحدة متفعّلة --}}
        @else
            <p style="color:red; font-weight:bold;">
                لا توجد طريقة متاحة لإرسال رمز التحقق، برجاء التواصل مع الإدارة.
            </p>
        @endif

        @if($emailEnabled || $whatsappEnabled)
            <button type="submit" class="btn-primary">أرسل رمز التحقق</button>
        @endif
    </form>
</div>

<!-- intl-tel-input JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.19/js/intlTelInput.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const otpMethodSelect = document.getElementById('otp_method');
    const emailField = document.getElementById('emailField');
    const phoneField = document.getElementById('phoneField');
    const emailInput = document.querySelector('input[name="email"]');
    const phoneInput = document.getElementById('phone');
    const phoneFullInput = document.getElementById('phone_full');
    const phoneError = document.getElementById('phone_error');
    const form = document.getElementById('otpForm');
    
    // Auto-populate from registration session
    const regEmail = @json(session('regemail'));
    const regPhone = @json(session('regphone'));
    const regPhoneDisplay = @json(session('regphone_display'));
    
    // Auto-select method based on available data
    if (otpMethodSelect) {
        if (regEmail && regPhone) {
            // Both available - default to email
            otpMethodSelect.value = 'email';
            toggleFields('email');
        } else if (regEmail) {
            // Only email available
            otpMethodSelect.value = 'email';
            toggleFields('email');
        } else if (regPhone) {
            // Only phone available
            otpMethodSelect.value = 'whatsapp';
            toggleFields('whatsapp');
        }
    }
    
    // Set phone display value and country based on stored phone
    function setPhoneDisplayValue() {
        if (!phoneInput || !iti) return;

        if (regPhone) {
            // Use the full international number to set both the country and number
            iti.setNumber(regPhone);
            if (regPhoneDisplay) {
                phoneInput.value = regPhoneDisplay;
            }
            updatePhoneNumber();
            phoneFullInput.value = regPhone;
            phoneError.textContent = '';
            phoneError.classList.remove('show');
            phoneInput.style.borderColor = '#5A936B';
            return;
        }

        // Fallback to the raw display string the user typed
        if (regPhoneDisplay) {
            phoneInput.value = regPhoneDisplay;
            updatePhoneNumber();
        }
    }
    
    // Initialize intl-tel-input
    let iti = null;
    
    function initPhoneInput() {
        if (phoneInput && !iti) {
            iti = window.intlTelInput(phoneInput, {
                initialCountry: "sa", 
                onlyCountries: ["sa", "bh", "ae", "kw", "qa", "om", "eg"],
                separateDialCode: true,
                autoPlaceholder: "polite",
                nationalMode: true,
                formatOnDisplay: true,
                customPlaceholder: function(selectedCountryPlaceholder, selectedCountryData) {
                    return selectedCountryPlaceholder;
                },
                utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.19/js/utils.js"
            });
            
            // Remove duplicate country entries after initialization
            setTimeout(function() {
                const countryList = document.querySelector('.iti__country-list');
                if (countryList) {
                    const countries = countryList.querySelectorAll('.iti__country');
                    const seen = new Set();
                    
                    countries.forEach(country => {
                        const countryCode = country.getAttribute('data-country-code');
                        if (seen.has(countryCode)) {
                            country.remove();
                        } else {
                            seen.add(countryCode);
                        }
                    });
                }
            }, 100);

            // Validate and update full number on input
            phoneInput.addEventListener('blur', updatePhoneNumber);
            phoneInput.addEventListener('keyup', updatePhoneNumber);
            phoneInput.addEventListener('countrychange', updatePhoneNumber);
        }
    }

    function updatePhoneNumber() {
        if (!iti) return;
        
        const value = phoneInput.value.trim();
        
        if (value) {
            if (iti.isValidNumber()) {
                phoneFullInput.value = iti.getNumber();
                phoneError.textContent = '';
                phoneError.classList.remove('show');
                phoneInput.style.borderColor = '#5A936B';
            } else {
                phoneFullInput.value = '';
                phoneError.textContent = 'رقم الهاتف غير صحيح';
                phoneError.classList.add('show');
                phoneInput.style.borderColor = '#d63333';
            }
        } else {
            phoneFullInput.value = '';
            phoneError.textContent = '';
            phoneError.classList.remove('show');
            phoneInput.style.borderColor = '#e0e0e0';
        }
    }

    // Initialize on page load if whatsapp only mode
    @if($whatsappEnabled && !$emailEnabled)
        initPhoneInput();
        // Set phone display value after initialization
        setTimeout(function() {
            setPhoneDisplayValue();
        }, 200);
    @endif

    // Handle method selection (both enabled)
    if (otpMethodSelect) {
        // Show appropriate field on page load if old value exists
        if (otpMethodSelect.value) {
            toggleFields(otpMethodSelect.value);
        }

        otpMethodSelect.addEventListener('change', function() {
            toggleFields(this.value);
        });
    }

    function toggleFields(method) {
        if (method === 'email') {
            emailField.classList.add('active');
            phoneField.classList.remove('active');
            emailInput.required = true;
            if (phoneInput) {
                phoneInput.required = false;
                phoneInput.value = '';
                phoneFullInput.value = '';
                phoneError.textContent = '';
                phoneError.classList.remove('show');
            }
        } else if (method === 'whatsapp') {
            phoneField.classList.add('active');
            emailField.classList.remove('active');
            if (phoneInput) phoneInput.required = true;
            emailInput.required = false;
            // Don't clear email value - keep it for reference
            // emailInput.value = ''; // REMOVED THIS LINE
            
            // Initialize phone input when switching to whatsapp
            initPhoneInput();
            
            // Set phone display value after initialization
            setTimeout(function() {
                setPhoneDisplayValue();
            }, 200);
        } else {
            emailField.classList.remove('active');
            phoneField.classList.remove('active');
            emailInput.required = false;
            if (phoneInput) phoneInput.required = false;
        }
    }

    // Form validation before submit
    if (form) {
        form.addEventListener('submit', function(e) {
            const selectedMethod = otpMethodSelect ? otpMethodSelect.value : 'whatsapp';
            
            if (selectedMethod === 'whatsapp' && phoneInput) {
                const value = phoneInput.value.trim();
                
                if (!value) {
                    e.preventDefault();
                    phoneError.textContent = 'الرجاء إدخال رقم الهاتف';
                    phoneError.classList.add('show');
                    phoneInput.focus();
                    return false;
                }
                
                if (!iti || !iti.isValidNumber()) {
                    e.preventDefault();
                    phoneError.textContent = 'الرجاء إدخال رقم هاتف صحيح مع كود الدولة';
                    phoneError.classList.add('show');
                    phoneInput.style.borderColor = '#d63333';
                    phoneInput.focus();
                    return false;
                }
                
                // Set the full international number
                phoneFullInput.value = iti.getNumber();
                
                console.log('Submitting phone:', phoneFullInput.value);
            }
        });
    }

    // Set old value if exists
    @if(old('phone_display'))
        if (phoneInput && iti) {
            phoneInput.value = "{{ old('phone_display') }}";
            updatePhoneNumber();
        }
    @endif
});
</script>

@endsection
