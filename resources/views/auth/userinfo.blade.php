<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <title>ReGen Ops Registration</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    

    <style>
        /*body {*/
        /*    background-image: url('public/asset/bg.jpg');*/
        /*    background-size: cover;*/
        /*    background-repeat: no-repeat;*/
        /*    background-position: center;*/
        /*    height: 100vh;*/
        /*    margin: 0;*/
        /*    padding: 0;*/
        /*}*/
        
         body {
            background-image: url('../public/asset/bg.jpg');
            background-size: cover;
            background-repeat: no-repeat;
            background-position: center;
            height: 100vh;
        }

        .left-section {
            padding: 30px;
            height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: flex-start;
        }

        .heading {
            color: #fdfdfd;
            margin-top: 0;
            /* Removed fixed margin to allow flex adjustment */
            font-size: 2rem;
        }

        .highlight {
            color: #00b386;
        }

        .right-section {
            background: #fff;
            padding: 20px 30px;
            border-radius: 12px;
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.2);
            max-width: 440px;
            width: 100%;
            max-height: 85vh;
            /* Constrain height to 85% of viewport height */
            overflow-y: auto;
            /* Enable vertical scrolling if content overflows */
            display: flex;
            flex-direction: column;
            /* Custom scrollbar */
            scrollbar-width: thin;
            /* Firefox */
            scrollbar-color: #2b6cb0 #f1f1f1;
            /* Firefox: thumb color, track color */
        }

        .right-section::-webkit-scrollbar {
            width: 6px;
            /* Minimal width for WebKit browsers */
        }

        .right-section::-webkit-scrollbar-track {
            background: #f1f1f1;
            /* Light gray track */
        }

        .right-section::-webkit-scrollbar-thumb {
            background-color: #2b6cb0;
            /* Thumb color */
            border-radius: 3px;
            /* Rounded edges */
        }

        .right-section::-webkit-scrollbar-thumb:hover {
            background-color: #245a97;
            /* Darker shade on hover */
        }

        .right-section h5 {
            font-weight: 700;
            margin-bottom: 1rem;
        }

        .form-container {
            flex-grow: 1;
            overflow-y: auto;
            /* Allow scrolling within form if needed */
            max-height: 70vh;
            /* Limit form height within right-section */
            /* Custom scrollbar */
            scrollbar-width: thin;
            /* Firefox */
            scrollbar-color: #2b6cb0 #f1f1f1;
            /* Firefox: thumb color, track color */
        }

        .form-container::-webkit-scrollbar {
            width: 6px;
            /* Minimal width for WebKit browsers */
        }

        .form-container::-webkit-scrollbar-track {
            background: #f1f1f1;
            /* Light gray track */
        }

        .form-container::-webkit-scrollbar-thumb {
            background-color: #2b6cb0;
            /* Thumb color */
            border-radius: 3px;
            /* Rounded edges */
        }

        .form-container::-webkit-scrollbar-thumb:hover {
            background-color: #245a97;
            /* Darker shade on hover */
        }

        .form-control {
            border-radius: 8px;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .form-control:focus {
            border-color: #2b6cb0;
            box-shadow: 0 0 0 0.2rem rgba(43, 108, 176, 0.25);
        }

        .form-control:invalid:not(:placeholder-shown) {
            border-color: #dc3545;
        }

        .error-message {
            color: #dc3545;
            font-size: 0.875rem;
            display: none;
            margin-top: 0.25rem;
        }

        .form-control:invalid:not(:placeholder-shown)+.error-message {
            display: block;
        }

        .btn-primary {
            background-color: #2b6cb0;
            border: none;
            border-radius: 8px;
        }

        .btn-primary:hover {
            background-color: #245a97;
        }

        .btn-outline-secondary {
            border-radius: 8px;
        }

        .btn-success:disabled {
            background-color: #6c757d;
            cursor: not-allowed;
        }

        .step {
            display: none;
        }

        .step.active {
            display: block;
        }

        .step-circle {
            width: 35px;
            height: 35px;
            background: #e2e8f0;
            border-radius: 50%;
            text-align: center;
            line-height: 35px;
            color: #4a5568;
            font-weight: bold;
            transition: background 0.3s, color 0.3s;
        }

        .step-circle.active {
            background: #2b6cb0;
            color: #fff;
        }

        .step-line {
            height: 4px;
            background: #e2e8f0;
            margin-top: 15px;
            transition: background 0.3s;
        }

        .step-line.active {
            background: #2b6cb0;
        }

        .mb-2 {
            margin-bottom: 0.5rem;
        }

        .form-label {
            margin-bottom: 0.3rem;
            font-weight: 500;
        }

        .required::after {
            content: '*';
            color: #dc3545;
            margin-left: 4px;
        }

        .btn-success {
            border-radius: 8px;
        }

        a {
            color: #2b6cb0;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }

        @media (max-width: 768px) {
            .left-section {
                padding: 15px;
                height: auto;
                min-height: 30vh;
            }

            .right-section {
                max-height: 90vh;
                padding: 15px 20px;
            }

            .form-container {
                max-height: 65vh;
            }

            .heading {
                font-size: 1.5rem;
            }
        }
    </style>
</head>

<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Left Section -->
            <div class="col-md-6 d-flex flex-column justify-content-center align-items-start left-section">
                <h2 class="heading">Streamline Your <span class="highlight">ReGen Ops</span> Journey</h2>
            </div>

            <!-- Right Section -->
            <div class="col-md-6 d-flex justify-content-center align-items-center">
                <div class="right-section">
                    <div class="text-center mb-4">
                        <h5>Create Your <strong>ReGen Ops</strong> Account</h5>
                    </div>

                    <!-- Stepper -->
                    <div class="d-flex justify-content-between mb-4">
                        <div class="step-circle active">1</div>
                        <div class="step-line flex-grow-1 mx-1"></div>
                        <div class="step-circle">2</div>
                        <div class="step-line flex-grow-1 mx-1"></div>
                        <div class="step-circle">3</div>
                        <div class="step-line flex-grow-1 mx-1"></div>
                        <div class="step-circle">4</div>
                        <div class="step-line flex-grow-1 mx-1"></div>
                        <div class="step-circle">5</div>
                    </div>

                    <!-- Form Container -->
                    <div class="form-container">
                        <form id="stepperForm" method="POST" action="{{ route('register.userinfo.save') }}" novalidate>
                            @csrf
                            <!-- STEP 1 -->
                            <div class="step active">
                                <label class="form-label required">Purpose</label>
                                <select name="purpose" class="form-control" required>
                                    <option value="" disabled selected>Choose your purpose</option>
                                    <option value="educational">Educational</option>
                                    <option value="freelance">Freelance</option>
                                    <option value="corporate">Corporate / Business</option>
                                    <option value="custom">Custom</option>
                                </select>
                                <span class="error-message">Please select a purpose.</span>
                                <div class="d-flex justify-content-end mt-3">
                                    <button type="button" class="btn btn-primary" onclick="nextStep()">Next</button>
                                </div>
                            </div>

                            <!-- STEP 2 -->
                            <!--<div class="step">-->
                            <!--    <label class="form-label required">Company Type</label>-->
                            <!--    <select name="companyType" class="form-control" onchange="toggleCompanyFields(this)"-->
                            <!--        required>-->
                            <!--        <option value="" disabled selected>Choose your company type</option>-->
                            <!--        <option value="registered">Registered Company</option>-->
                            <!--        <option value="nonRegistered">Non-Registered</option>-->
                            <!--    </select>-->
                            <!--    <span class="error-message">Please select a company type.</span>-->
                               
                            <!--    <div class="mt-2" id="registeredFields" style="display: none;">-->
                                    
                                     <!--shankar-->
                            <!--   <label class="form-label required">Select Country</label>-->
                            <!--    <select id="countrySelect" name="country" class="form-control" required>-->
                            <!--        <option value="" disabled selected>Choose your Country</option>-->
                            <!--        <option value="IN">India</option>-->
                            <!--        <option value="US">United States</option>-->
                            <!--        <option value="GB">United Kingdom</option>-->
                            <!--        <option value="CA">Canada</option>-->
                            <!--        <option value="AU">Australia</option>-->
                            <!--        <option value="DE">Germany</option>-->
                            <!--        <option value="FR">France</option>-->
                                     
                            <!--    </select>-->
                                
                            <!--    <script>-->
                            <!--      async function setCountryByGeo() {-->
                            <!--        try {-->
                            <!--          const response = await fetch('https://ipapi.co/json/');-->
                            <!--          if (!response.ok) throw new Error('Network response not OK');-->
                                      
                            <!--          const data = await response.json();-->
                            <!--          const userCountryCode = data.country;  -->
                                
                            <!--          const select = document.getElementById('countrySelect');-->
                            <!--          for (const option of select.options) {-->
                            <!--            if (option.value === userCountryCode) {-->
                            <!--              option.selected = true;-->
                            <!--              break;-->
                            <!--            }-->
                            <!--          }-->
                            <!--        } catch (error) {-->
                            <!--          console.error('Error fetching geolocation:', error);-->
                                       
                            <!--        }-->
                            <!--      }-->
                                
                            <!--      window.onload = setCountryByGeo;-->
                            <!--    </script>-->

                            <!--    <span class="error-message">Please select a company type.</span>-->
                                        
                                <!--shankar-->
                            <!--        <label class="form-label required">Director Identification Number (DIN)</label>-->
                            <!--        <input type="text" name="din" class="form-control mb-2"-->
                            <!--            placeholder="Director Identification Number (DIN)" pattern="[0-9]{8}" disabled-->
                            <!--            required>-->
                            <!--        <span class="error-message">Enter a valid 8-digit DIN.</span>-->
                            <!--        <label class="form-label required">GST Number</label>-->
                            <!--        <input type="text" name="gst" class="form-control mb-2"-->
                            <!--            placeholder="GST Number"-->
                            <!--            pattern="[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[1-9A-Z]{1}Z[0-9A-Z]{1}" disabled-->
                            <!--            required>-->
                            <!--        <span class="error-message">Enter a valid GST number (e.g., 22AAAAA0000A1Z5).</span>-->
                            <!--        <label class="form-label">TAN Number</label>-->
                            <!--        <input type="text" name="tan" class="form-control mb-2"-->
                            <!--            placeholder="TAN Number" pattern="[A-Z]{4}[0-9]{5}[A-Z]{1}" disabled>-->
                            <!--        <span class="error-message">Enter a valid TAN number (e.g., AAAA99999A).</span>-->
                            <!--        <label class="form-label">Company Registration Number</label>-->
                            <!--        <input type="text" name="companyReg" class="form-control mb-2"-->
                            <!--            placeholder="Company Registration Number" pattern="[A-Z0-9]{10,20}" disabled>-->
                            <!--        <span class="error-message">Enter a valid company registration number (10-20-->
                            <!--            alphanumeric characters).</span>-->
                            <!--        <label class="form-label">Deed Certificate Details</label>-->
                            <!--        <input type="text" name="deed" class="form-control mb-2"-->
                            <!--            placeholder="Deed Certificate Details" pattern=".{10,100}" disabled>-->
                            <!--        <span class="error-message">Enter valid deed certificate details (10-100-->
                            <!--            characters).</span>-->
                            <!--    </div>-->
                            <!--    <div class="mt-2" id="nonRegisteredFields" style="display: none;">-->
                            <!--        <label class="form-label required">PAN Card Number</label>-->
                            <!--        <input type="text" name="pancard" class="form-control mb-2"-->
                            <!--            placeholder="PAN Card Number" pattern="[A-Z]{5}[0-9]{4}[A-Z]{1}" disabled-->
                            <!--            required>-->
                            <!--        <span class="error-message">Enter a valid PAN number (e.g., AAAAA9999A).</span>-->
                            <!--        <label class="form-label">Equivalent ID Details</label>-->
                            <!--        <input type="text" name="equivDetails" class="form-control mb-2"-->
                            <!--            placeholder="Equivalent ID Details" pattern=".{10,100}" disabled>-->
                            <!--        <span class="error-message">Enter valid ID details (10-100 characters).</span>-->
                            <!--    </div>-->
                            <!--    <div class="d-flex justify-content-between mt-3">-->
                            <!--        <button type="button" class="btn btn-outline-secondary"-->
                            <!--            onclick="prevStep()">Previous</button>-->
                            <!--        <button type="button" class="btn btn-primary" onclick="nextStep()">Next</button>-->
                            <!--    </div>-->
                            <!--</div>-->
                            
                            <!-- Company Type Dropdown -->
<div class="step">
    <label class="form-label required">Company Type</label>
    <select name="companyType" class="form-control" onchange="toggleCompanyFields(this)" required>
        <option value="" disabled selected>Choose your company type</option>
        <option value="registered">Registered Company</option>
        <option value="nonRegistered">Non-Registered</option>
    </select>
    <span class="error-message">Please select a company type.</span>

    <!-- Registered Fields -->
    <div class="mt-2" id="registeredFields" style="display: none;">
        <label class="form-label required">Select Country</label>
        <select id="countrySelect" name="country" class="form-control" onchange="toggleCountryFields()" required>
            <option value="" disabled selected>Choose your Country</option>
            <option value="IN">India</option>
            <option value="US">United States</option>
            <option value="GB">United Kingdom</option>
            <option value="DE">Germany</option>
            <option value="FR">France</option>
            <option value="AU">Australia</option>
            <option value="CA">Canada</option>
        </select>

        <!-- Common fields (conditionally shown below) -->
        <div id="field_din" style="display:none;">
            <label class="form-label required">Director Identification Number (DIN)</label>
            <input type="text" name="din" class="form-control mb-2"
                   placeholder="DIN" pattern="[0-9]{8}">
        </div>

        <div id="field_gst" style="display:none;">
            <label class="form-label required">GST Number</label>
            <input type="text" name="gst" class="form-control mb-2"
                   placeholder="GSTIN (e.g. 22AAAAA0000A1Z5)"
                   pattern="[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[1-9A-Z]{1}Z[0-9A-Z]{1}">
        </div>

        <div id="field_tan" style="display:none;">
            <label class="form-label">TAN Number</label>
            <input type="text" name="tan" class="form-control mb-2"
                   placeholder="TAN (e.g. AAAA99999A)"
                   pattern="[A-Z]{4}[0-9]{5}[A-Z]{1}">
        </div>

        <div id="field_ein" style="display:none;">
            <label class="form-label">EIN / Federal Tax ID</label>
            <input type="text" name="ein" class="form-control mb-2"
                   placeholder="Employer Identification Number">
        </div>

        <div id="field_vat" style="display:none;">
            <label class="form-label">VAT Number</label>
            <input type="text" name="vat" class="form-control mb-2"
                   placeholder="VAT Number">
        </div>

        <div id="field_companyReg">
            <label class="form-label">Company Registration Number</label>
            <input type="text" name="companyReg" class="form-control mb-2"
                   placeholder="Company Registration Number" pattern="[A-Z0-9]{10,20}">
        </div>

        <!--<div id="field_deed">-->
        <!--    <label class="form-label">Deed Certificate Details</label>-->
        <!--    <input type="text" name="deed" class="form-control mb-2"-->
        <!--           placeholder="Deed Certificate Details" pattern=".{10,100}">-->
        <!--</div>-->
    </div>

    <!-- Non-Registered Fields -->
    <div class="mt-2" id="nonRegisteredFields" style="display: none;">
        <label class="form-label required">PAN Card Number</label>
        <input type="text" name="pancard" class="form-control mb-2"
               placeholder="PAN Card Number" pattern="[A-Z]{5}[0-9]{4}[A-Z]{1}">
        <label class="form-label">Equivalent ID Details</label>
        <input type="text" name="equivDetails" class="form-control mb-2"
               placeholder="Equivalent ID Details" pattern=".{10,100}">
    </div>

    <!-- Navigation Buttons -->
    <div class="d-flex justify-content-between mt-3">
        <button type="button" class="btn btn-outline-secondary" onclick="prevStep()">Previous</button>
        <button type="button" class="btn btn-primary" onclick="nextStep()">Next</button>
    </div>
</div>

<!-- Geo-location + Logic Script -->
<script>
    // Autofill country by IP location
    async function setCountryByGeo() {
        try {
            const response = await fetch('https://ipapi.co/json/');
            const data = await response.json();
            const userCountryCode = data.country;
            const select = document.getElementById('countrySelect');
            for (const option of select.options) {
                if (option.value === userCountryCode) {
                    option.selected = true;
                    toggleCountryFields();
                    break;
                }
            }
        } catch (error) {
            console.error('Geolocation error:', error);
        }
    }

    // Show/hide based on company type
    function toggleCompanyFields(select) {
        const registered = document.getElementById('registeredFields');
        const nonRegistered = document.getElementById('nonRegisteredFields');

        if (select.value === 'registered') {
            registered.style.display = 'block';
            nonRegistered.style.display = 'none';
        } else {
            registered.style.display = 'none';
            nonRegistered.style.display = 'block';
        }
    }

    // Show tax fields based on country selection
    function toggleCountryFields() {
        const country = document.getElementById('countrySelect').value;

        const show = (id, show = true) => {
            document.getElementById(id).style.display = show ? 'block' : 'none';
        };

        // Hide all initially
        show('field_din', false);
        show('field_gst', false);
        show('field_tan', false);
        show('field_ein', false);
        show('field_vat', false);

        switch (country) {
            case 'IN':
                show('field_gst');

                break;
            case 'US':
                show('field_ein');
                break;
            case 'GB':
            case 'DE':
            case 'FR':
            case 'AU':
            case 'CA':
                show('field_vat');
                break;
        }
    }

    window.onload = setCountryByGeo;
</script>


                            <!-- STEP 3 -->
                            <div class="step">
                                <label class="form-label required">Organization Name</label>
                                <input type="text" name="domain" class="form-control mb-2"
                                    placeholder="Your Domain Name (e.g., example.com)"
                                    pattern="^([a-zA-Z0-9-]+\.)+[a-zA-Z]{2,}$" required>
                                <span class="error-message">Enter a valid Organization name (e.g., example.com).</span>
                                <label class="form-label">Company URL</label>
                                <input type="url" name="website" class="form-control"
                                    placeholder="Company Website URL (https://...)"
                                    pattern="https?://.+[a-zA-Z]{2,}$">
                                <span class="error-message">Enter a valid URL starting with http:// or https://.</span>
                                <div class="d-flex justify-content-between mt-3">
                                    <button type="button" class="btn btn-outline-secondary"
                                        onclick="prevStep()">Previous</button>
                                    <button type="button" class="btn btn-primary" onclick="nextStep()">Next</button>
                                </div>
                            </div>

                            <!-- STEP 4 -->
                            <div class="step">
                                <label class="form-label required">Research Preferences</label>
                                <select name="researchCategory" class="form-control"
                                    onchange="toggleResearchFields(this)" required>
                                    <option value="" disabled selected>Select a research area</option>
                                    <option value="paidCampaigns">Paid Campaigns</option>
                                    <option value="socialMedia">Social Media</option>
                                    <option value="toolsTech">Tools & Technologies</option>
                                    <option value="seo">SEO</option>
                                </select>
                                <span class="error-message">Please select a research area.</span>
                                <div id="paidCampaignsFields" class="mb-3 mt-2" style="display: none;">
                                    <h6>Paid Campaign Platforms (at least one required):</h6>
                                    <label class="form-label">Facebook Ad Manager ID</label>
                                    <input type="text" name="fbAdManager" class="form-control mb-2"
                                        placeholder="Facebook Ad Manager ID" pattern="[0-9]{10,20}" disabled>
                                    <span class="error-message">Enter a valid Facebook Ad Manager ID (10-20
                                        digits).</span>
                                    <label class="form-label">Google Ads Manager ID</label>
                                    <input type="text" name="googleAdManager" class="form-control mb-2"
                                        placeholder="Google Ads Manager ID" pattern="[0-9-]{10,20}" disabled>
                                    <span class="error-message">Enter a valid Google Ads Manager ID (10-20 digits or
                                        with hyphens).</span>
                                    <label class="form-label">Bing Ads Manager ID</label>
                                    <input type="text" name="Bing" class="form-control mb-2"
                                        placeholder="Bing Ads Manager ID" pattern="[0-9]{10,20}" disabled>
                                    <span class="error-message">Enter a valid Bing Ads Manager ID (10-20
                                        digits).</span>
                                    <label class="form-label">LinkedIn Ads Manager ID</label>
                                    <input type="text" name="linkedin" class="form-control mb-2"
                                        placeholder="LinkedIn Ads Manager ID" pattern="[0-9]{10,20}" disabled>
                                    <span class="error-message">Enter a valid LinkedIn Ads Manager ID (10-20
                                        digits).</span>
                                    <label class="form-label">Quora Ads Manager ID</label>
                                    <input type="text" name="quora" class="form-control mb-2"
                                        placeholder="Quora Ads Manager ID" pattern="[0-9]{10,20}" disabled>
                                    <span class="error-message">Enter a valid Quora Ads Manager ID (10-20
                                        digits).</span>
                                    <label class="form-label">Medium Campaign ID</label>
                                    <input type="text" name="medium" class="form-control mb-2"
                                        placeholder="Medium Campaign ID" pattern="[0-9a-zA-Z]{10,20}" disabled>
                                    <span class="error-message">Enter a valid Medium Campaign ID (10-20 alphanumeric
                                        characters).</span>
                                    <label class="form-label">TikTok Ads Manager ID</label>
                                    <input type="text" name="tiktok" class="form-control mb-2"
                                        placeholder="TikTok Ads Manager ID" pattern="[0-9]{10,20}" disabled>
                                    <span class="error-message">Enter a valid TikTok Ads Manager ID (10-20
                                        digits).</span>
                                    <label class="form-label">Pinterest Ads Manager ID</label>
                                    <input type="text" name="pintrest" class="form-control mb-2"
                                        placeholder="Pinterest Ads Manager ID" pattern="[0-9]{10,20}" disabled>
                                    <span class="error-message">Enter a valid Pinterest Ads Manager ID (10-20
                                        digits).</span>
                                </div>
                                <div id="socialMediaFields" class="mb-3 mt-2" style="display: none;">
                                    <h6>Social Media Links (at least one required):</h6>
                                    <label class="form-label">Facebook Page URL</label>
                                    <input type="url" name="facebookUrl" class="form-control mb-2"
                                        placeholder="Facebook Page URL" pattern="https?://(www\.)?facebook\.com/.+"
                                        disabled>
                                    <span class="error-message">Enter a valid Facebook URL.</span>
                                    <label class="form-label">Instagram Profile URL</label>
                                    <input type="url" name="instagramUrl" class="form-control mb-2"
                                        placeholder="Instagram Profile URL"
                                        pattern="https?://(www\.)?instagram\.com/.+" disabled>
                                    <span class="error-message">Enter a valid Instagram URL.</span>
                                    <label class="form-label">Medium Profile URL</label>
                                    <input type="url" name="medium" class="form-control mb-2"
                                        placeholder="Medium Profile URL" pattern="https?://(www\.)?medium\.com/.+"
                                        disabled>
                                    <span class="error-message">Enter a valid Medium URL.</span>
                                    <label class="form-label">YouTube Channel URL</label>
                                    <input type="url" name="youtubeUrl" class="form-control mb-2"
                                        placeholder="YouTube Channel URL" pattern="https?://(www\.)?youtube\.com/.+"
                                        disabled>
                                    <span class="error-message">Enter a valid YouTube URL.</span>
                                    <label class="form-label">TikTok Profile URL</label>
                                    <input type="url" name="tiktokurl" class="form-control mb-2"
                                        placeholder="TikTok Profile URL" pattern="https?://(www\.)?tiktok\.com/.+"
                                        disabled>
                                    <span class="error-message">Enter a valid TikTok URL.</span>
                                    <label class="form-label">Pinterest Profile URL</label>
                                    <input type="url" name="pinterestUrl" class="form-control mb-2"
                                        placeholder="Pinterest Profile URL"
                                        pattern="https?://(www\.)?pinterest\.com/.+" disabled>
                                    <span class="error-message">Enter a valid Pinterest URL.</span>
                                </div>
                                <div id="toolsTechFields" class="mb-3 mt-2" style="display: none;">
                                    <h6>Tools & Technologies Used:</h6>
                                    <label class="form-label required">CMS Tools</label>
                                    <input type="text" name="cmsTools" class="form-control mb-2"
                                        placeholder="CMS Tools (e.g., WordPress, Drupal)" pattern="[a-zA-Z0-9,\s]+"
                                        disabled required>
                                    <span class="error-message">Enter valid CMS tools (alphanumeric, commas,
                                        spaces).</span>
                                    <label class="form-label">PHP Frameworks</label>
                                    <input type="text" name="phpTools" class="form-control mb-2"
                                        placeholder="PHP Frameworks (e.g., Laravel, Symfony)"
                                        pattern="[a-zA-Z0-9,\s]+" disabled>
                                    <span class="error-message">Enter valid PHP frameworks (alphanumeric, commas,
                                        spaces).</span>
                                </div>
                                <div id="seoFields" class="mb-3 mt-2" style="display: none;">
                                    <h6>SEO Tools & Details:</h6>
                                    <label class="form-label required">SEO Tools/Details</label>
                                    <input type="text" name="seoDetails" class="form-control mb-2"
                                        placeholder="Your SEO Tools / Details" pattern="[a-zA-Z0-9,\s]+" disabled
                                        required>
                                    <span class="error-message">Enter valid SEO tools/details (alphanumeric, commas,
                                        spaces).</span>
                                </div>
                                <div class="d-flex justify-content-between mt-3">
                                    <button type="button" class="btn btn-outline-secondary"
                                        onclick="prevStep()">Previous</button>
                                    <button type="button" class="btn btn-primary" onclick="nextStep()">Next</button>
                                </div>
                            </div>

                            <!-- STEP 5 -->
                            <div class="step">
                                <h6 class="mb-3">Review your details and submit your registration.</h6>
                                <div class="d-flex justify-content-between">
                                    <button type="button" class="btn btn-outline-secondary"
                                        onclick="prevStep()">Previous</button>
                                    <button type="submit" class="btn btn-success" id="submitButton"
                                        disabled>Submit</button>
                                </div>
                            </div>
                        </form>
                    </div>

                    <div class="text-center mt-3">
                        <a href="{{ route('login') }}">Already have an account? Login</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        let currentStep = 0;
        const steps = document.querySelectorAll('.step');
        const circles = document.querySelectorAll('.step-circle');
        const lines = document.querySelectorAll('.step-line');
        const submitButton = document.getElementById('submitButton');
        const completedSteps = new Array(steps.length).fill(false);

        function showStep(step) {
            steps.forEach((s, i) => s.classList.toggle('active', i === step));
            circles.forEach((c, i) => c.classList.toggle('active', i <= step));
            lines.forEach((l, i) => l.classList.toggle('active', i < step));
            updateSubmitButton();
        }

        function updateSubmitButton() {
            submitButton.disabled = !completedSteps.every(completed => completed);
        }

        function validateInputs(step) {
            const stepElement = steps[step];
            const inputs = stepElement.querySelectorAll('input:not(:disabled), select:not(:disabled)');
            let isValid = true;

            if (step === 0) {
                const purpose = stepElement.querySelector('[name="purpose"]');
                if (!purpose.value) {
                    isValid = false;
                    purpose.reportValidity();
                }
            } else if (step === 1) {
                const companyType = stepElement.querySelector('[name="companyType"]');
                if (!companyType.value) {
                    isValid = false;
                    companyType.reportValidity();
                    return isValid;
                }

                if (companyType.value === 'registered') {
                    const din = stepElement.querySelector('[name="din"]');
                    const gst = stepElement.querySelector('[name="gst"]');
                    const optionalFields = ['tan', 'companyReg', 'deed'].map(name => stepElement.querySelector(
                        `[name="${name}"]`));

                    if (!din.value || (din.pattern && !new RegExp(`^${din.pattern}$`).test(din.value))) {
                        isValid = false;
                        din.reportValidity();
                    }
                    if (!gst.value || (gst.pattern && !new RegExp(`^${gst.pattern}$`).test(gst.value))) {
                        isValid = false;
                        gst.reportValidity();
                    }
                    optionalFields.forEach(field => {
                        if (field.value && field.pattern && !new RegExp(`^${field.pattern}$`).test(field.value)) {
                            isValid = false;
                            field.reportValidity();
                        }
                    });
                } else if (companyType.value === 'nonRegistered') {
                    const pancard = stepElement.querySelector('[name="pancard"]');
                    const equivDetails = stepElement.querySelector('[name="equivDetails"]');

                    if (!pancard.value || (pancard.pattern && !new RegExp(`^${pancard.pattern}$`).test(pancard.value))) {
                        isValid = false;
                        pancard.reportValidity();
                    }
                    if (equivDetails.value && equivDetails.pattern && !new RegExp(`^${equivDetails.pattern}$`).test(
                            equivDetails.value)) {
                        isValid = false;
                        equivDetails.reportValidity();
                    }
                }
            } else if (step === 2) {
                const domain = stepElement.querySelector('[name="domain"]');
                const website = stepElement.querySelector('[name="website"]');

                if (!domain.value || (domain.pattern && !new RegExp(`^${domain.pattern}$`).test(domain.value))) {
                    isValid = false;
                    domain.reportValidity();
                }
                if (website.value && website.pattern && !new RegExp(`^${website.pattern}$`).test(website.value)) {
                    isValid = false;
                    website.reportValidity();
                }
            } else if (step === 3) {
                const researchCategory = stepElement.querySelector('[name="researchCategory"]');
                if (!researchCategory.value) {
                    isValid = false;
                    researchCategory.reportValidity();
                    return isValid;
                }

                if (researchCategory.value === 'paidCampaigns') {
                    const fields = ['fbAdManager', 'googleAdManager', 'Bing', 'linkedin', 'quora', 'medium', 'tiktok',
                            'pintrest'
                        ]
                        .map(name => stepElement.querySelector(`[name="${name}"]`));
                    const hasAtLeastOne = fields.some(field => field.value);
                    fields.forEach(field => {
                        if (field.value && field.pattern && !new RegExp(`^${field.pattern}$`).test(field.value)) {
                            isValid = false;
                            field.reportValidity();
                        }
                    });
                    if (!hasAtLeastOne) {
                        isValid = false;
                        fields[0].reportValidity();
                    }
                } else if (researchCategory.value === 'socialMedia') {
                    const fields = ['facebookUrl', 'instagramUrl', 'medium', 'youtubeUrl', 'tiktokurl', 'pinterestUrl']
                        .map(name => stepElement.querySelector(`[name="${name}"]`));
                    const hasAtLeastOne = fields.some(field => field.value);
                    fields.forEach(field => {
                        if (field.value && field.pattern && !new RegExp(`^${field.pattern}$`).test(field.value)) {
                            isValid = false;
                            field.reportValidity();
                        }
                    });
                    if (!hasAtLeastOne) {
                        isValid = false;
                        fields[0].reportValidity();
                    }
                } else if (researchCategory.value === 'toolsTech') {
                    const cmsTools = stepElement.querySelector('[name="cmsTools"]');
                    const phpTools = stepElement.querySelector('[name="phpTools"]');

                    if (!cmsTools.value || (cmsTools.pattern && !new RegExp(`^${cmsTools.pattern}$`).test(cmsTools
                            .value))) {
                        isValid = false;
                        cmsTools.reportValidity();
                    }
                    if (phpTools.value && phpTools.pattern && !new RegExp(`^${phpTools.pattern}$`).test(phpTools.value)) {
                        isValid = false;
                        phpTools.reportValidity();
                    }
                } else if (researchCategory.value === 'seo') {
                    const seoDetails = stepElement.querySelector('[name="seoDetails"]');
                    if (!seoDetails.value || (seoDetails.pattern && !new RegExp(`^${seoDetails.pattern}$`).test(seoDetails
                            .value))) {
                        isValid = false;
                        seoDetails.reportValidity();
                    }
                }
            }

            return isValid;
        }

        function nextStep() {
            if (currentStep < steps.length - 1) {
                if (validateInputs(currentStep)) {
                    completedSteps[currentStep] = true;
                    currentStep++;
                    showStep(currentStep);
                    if (validateInputs(currentStep)) {
                        completedSteps[currentStep] = true;
                    }
                    updateSubmitButton();
                } else {
                    steps[currentStep].querySelectorAll('input:not(:disabled), select:not(:disabled)').forEach(input => {
                        if (input.required || (input.value && input.pattern)) {
                            input.reportValidity();
                        }
                    });
                }
            }
        }

        function prevStep() {
            if (currentStep > 0) {
                currentStep--;
                showStep(currentStep);
                updateSubmitButton();
            }
        }

        function toggleCompanyFields(select) {
            const reg = document.getElementById('registeredFields');
            const nonReg = document.getElementById('nonRegisteredFields');
            const regInputs = reg.querySelectorAll('input');
            const nonRegInputs = nonReg.querySelectorAll('input');

            reg.style.display = select.value === 'registered' ? 'block' : 'none';
            nonReg.style.display = select.value === 'nonRegistered' ? 'block' : 'none';
            regInputs.forEach(i => i.disabled = select.value !== 'registered');
            nonRegInputs.forEach(i => i.disabled = select.value !== 'nonRegistered');
            completedSteps[currentStep] = validateInputs(currentStep);
            updateSubmitButton();
        }

        function toggleResearchFields(select) {
            const all = ['paidCampaignsFields', 'socialMediaFields', 'toolsTechFields', 'seoFields'];
            all.forEach(id => {
                const el = document.getElementById(id);
                el.style.display = 'none';
                el.querySelectorAll('input').forEach(i => i.disabled = true);
            });

            if (select.value) {
                const selected = document.getElementById(select.value + 'Fields');
                selected.style.display = 'block';
                selected.querySelectorAll('input').forEach(i => i.disabled = false);
            }
            completedSteps[currentStep] = validateInputs(currentStep);
            updateSubmitButton();
        }

        completedSteps[0] = validateInputs(0);
        showStep(currentStep);
        updateSubmitButton();
    </script>
</body>

</html>
