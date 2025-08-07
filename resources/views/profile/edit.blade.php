@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card shadow-sm">
        <div class="card-header ctext-white">
            <h4><strong>Update Profile</strong></h4>
        </div>
        <div class="card-body">
            <form id="profileForm" method="POST" action="{{ route('profile.update') }}">
                @csrf
                <div class="accordion" id="profileAccordion">
                    <!-- Basic Info -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingBasic">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapseBasic" aria-expanded="true"
                                aria-controls="collapseBasic">
                                Basic Info
                            </button>
                        </h2>
                        <div id="collapseBasic" class="accordion-collapse collapse show"
                            aria-labelledby="headingBasic" data-bs-parent="#profileAccordion">
                            <div class="accordion-body">
                                <div class="mb-3">
                                    <label class="form-label ">Name</label>
                                    <input type="text" name="name" class="form-control"
                                        value="{{ old('name', $user->name ?? '') }}" >
                                    <span class="error-message">Please enter a valid name.</span>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label ">Email</label>
                                    <input type="email" name="email" class="form-control"
                                        value="{{ old('email', $user->email ?? '') }}" >
                                    <span class="error-message">Please enter a valid email address.</span>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label ">Contact</label>
                                    <input type="text" name="contact" class="form-control"
                                        value="{{ old('contact', $user->contact ?? '') }}" >
                                    <span class="error-message">Please enter a valid email address.</span>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label ">Purpose</label>
                                    <select name="purpose" class="form-control" >
                                        <option value="" disabled {{ old('purpose', $user->purpose ?? '') === '' ? 'selected' : '' }}>Select your purpose</option>
                                        <option value="marketing" {{ old('purpose', $user->purpose ?? '') === 'marketing' ? 'selected' : '' }}>Marketing</option>
                                        <option value="sales" {{ old('purpose', $user->purpose ?? '') === 'sales' ? 'selected' : '' }}>Sales</option>
                                        <option value="research" {{ old('purpose', $user->purpose ?? '') === 'research' ? 'selected' : '' }}>Research</option>
                                        <option value="development" {{ old('purpose', $user->purpose ?? '') === 'development' ? 'selected' : '' }}>Development</option>
                                        <option value="other" {{ old('purpose', $user->purpose ?? '') === 'other' ? 'selected' : '' }}>Other</option>
                                    </select>
                                    <span class="error-message">Please select a purpose.</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Business Registration -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingBusiness">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseBusiness" aria-expanded="false" aria-controls="collapseBusiness">
                                Business Registration
                            </button>
                        </h2>
                        <div id="collapseBusiness" class="accordion-collapse collapse" aria-labelledby="headingBusiness" data-bs-parent="#profileAccordion">
                            <div class="accordion-body">
                                <div class="mb-3">
                                    <label class="form-label ">Company Type</label>
                                    <select name="company_type" class="form-control" onchange="toggleCompanyFields(this)" >
                                        <option value="" disabled {{ old('company_type', $user->company_type ?? '') === '' ? 'selected' : '' }}>Choose your company type</option>
                                        <option value="registered" {{ old('company_type', $user->company_type ?? '') === 'registered' ? 'selected' : '' }}>Registered Company</option>
                                        <option value="nonRegistered" {{ old('company_type', $user->company_type ?? '') === 'nonRegistered' ? 'selected' : '' }}>Non-Registered</option>
                                    </select>
                                    <span class="error-message">Please select a company type.</span>
                                </div>
                                <div id="registeredFields" style="display: {{ old('company_type', $user->company_type ?? '') === 'registered' ? 'block' : 'none' }}">
                                    <div class="mb-3">
                                        <label class="form-label ">Director Identification Number (DIN)</label>
                                        <input type="text" name="din" class="form-control" placeholder="Director Identification Number (DIN)" value="{{ old('din', $user->din ?? '') }}" pattern="[0-9]{8}" title="DIN must be an 8-digit number" >
                                        <span class="error-message">Enter a valid 8-digit DIN.</span>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label ">GST Number</label>
                                        <input type="text" name="gst" class="form-control" placeholder="GST Number" value="{{ old('gst', $user->gst ?? '') }}" pattern="[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[1-9A-Z]{1}Z[0-9A-Z]{1}" title="GST must follow the format: 22ABCDE1234F1Z5" >
                                        <span class="error-message">Enter a valid GST number (e.g., 22AAAAA0000A1Z5).</span>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">TAN Number</label>
                                        <input type="text" name="tan" class="form-control" placeholder="TAN Number" value="{{ old('tan', $user->tan ?? '') }}" pattern="[A-Z]{4}[0-9]{5}[A-Z]{1}" title="TAN must be a 10-character alphanumeric code">
                                        <span class="error-message">Enter a valid TAN number (e.g., AAAA99999A).</span>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Company Registration Number</label>
                                        <input type="text" name="company_reg" class="form-control" placeholder="Company Registration Number" value="{{ old('company_reg', $user->company_reg ?? '') }}" pattern="[A-Z0-9]{10,20}" title="Enter a valid company registration number (10-20 alphanumeric characters)">
                                        <span class="error-message">Enter a valid company registration number (10-20 alphanumeric characters).</span>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Deed Certificate Details</label>
                                        <input type="text" name="deed" class="form-control" placeholder="Deed Certificate Details" value="{{ old('deed', $user->deed ?? '') }}" pattern=".{10,100}" title="Enter valid deed certificate details (10-100 characters)">
                                        <span class="error-message">Enter valid deed certificate details (10-100 characters).</span>
                                    </div>
                                </div>
                                <div id="nonRegisteredFields" style="display: {{ old('company_type', $user->company_type ?? '') === 'nonRegistered' ? 'block' : 'none' }}">
                                    <div class="mb-3">
                                        <label class="form-label ">PAN Card Number</label>
                                        <input type="text" name="pancard" class="form-control" placeholder="PAN Card Number" value="{{ old('pancard', $user->pancard ?? '') }}" pattern="[A-Z]{5}[0-9]{4}[A-Z]{1}" title="PAN must be a 10-character alphanumeric code" >
                                        <span class="error-message">Enter a valid PAN number (e.g., AAAAA9999A).</span>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Equivalent ID Details</label>
                                        <input type="text" name="equiv_details" class="form-control" placeholder="Equivalent ID Details" value="{{ old('equiv_details', $user->equiv_details ?? '') }}" pattern=".{10,100}" title="Enter valid ID details (10-100 characters)">
                                        <span class="error-message">Enter valid ID details (10-100 characters).</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Web Presence -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingWeb">
                            <button class="accordion-button collapsed" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseWeb" aria-expanded="false"
                                aria-controls="collapseWeb">
                                Web Presence
                            </button>
                        </h2>
                        <div id="collapseWeb" class="accordion-collapse collapse"
                            aria-labelledby="headingWeb" data-bs-parent="#profileAccordion">
                            <div class="accordion-body">
                                <div class="mb-3">
                                    <label class="form-label">Domain</label>
                                    <input type="text" name="domain" class="form-control"
                                        value="{{ old('domain', $user->domain ?? '') }}"
                                        pattern="^(?!-)[A-Za-z0-9-]{1,63}(?<!-)(\.[A-Za-z]{2,})+$"
                                        title="Enter a valid domain (e.g., example.com)">
                                    <span class="error-message">Enter a valid domain (e.g., example.com).</span>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Website</label>
                                    <input type="text" name="website" class="form-control"
                                        value="{{ old('website', $user->website ?? '') }}"
                                        pattern="https?://.+"
                                        title="Enter a valid URL starting with http:// or https://">
                                    <span class="error-message">Enter a valid URL starting with http:// or https://.</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Tools -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingTools">
                            <button class="accordion-button collapsed" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseTools"
                                aria-expanded="false" aria-controls="collapseTools">
                                Tools
                            </button>
                        </h2>
                        <div id="collapseTools" class="accordion-collapse collapse"
                            aria-labelledby="headingTools" data-bs-parent="#profileAccordion">
                            <div class="accordion-body">
                                <div class="mb-3">
                                    <label class="form-label">Research Category</label>
                                    <select name="research_category" class="form-control" onchange="toggleResearchFields(this)">
                                        <option value="">Select Research Category</option>
                                        <option value="paidCampaigns" {{ old('research_category', $user->research_category ?? '') === 'paidCampaigns' ? 'selected' : '' }}>Paid Campaigns</option>
                                        <option value="socialMedia" {{ old('research_category', $user->research_category ?? '') === 'socialMedia' ? 'selected' : '' }}>Social Media</option>
                                        <option value="toolsTech" {{ old('research_category', $user->research_category ?? '') === 'toolsTech' ? 'selected' : '' }}>Tools & Tech</option>
                                        <option value="seo" {{ old('research_category', $user->research_category ?? '') === 'seo' ? 'selected' : '' }}>SEO</option>
                                    </select>
                                    <span class="error-message">Please select a research category.</span>
                                </div>
                                <div id="paidCampaignsFields" style="display: {{ old('research_category', $user->research_category ?? '') === 'paidCampaigns' ? 'block' : 'none' }}">
                                    @foreach (['fb_ad_manager', 'google_ad_manager', 'bing', 'linkedin', 'quora', 'medium', 'tiktok', 'pinterest'] as $field)
                                    <div class="mb-3">
                                        <label class="form-label">{{ ucwords(str_replace('_', ' ', $field)) }}</label>
                                        <input type="text" name="{{ $field }}" class="form-control"
                                            value="{{ old($field, $user->$field ?? '') }}"
                                            pattern="https?://.+"
                                            title="Enter a valid URL starting with http:// or https://">
                                        <span class="error-message">Enter a valid URL starting with http:// or https://.</span>
                                    </div>
                                    @endforeach
                                </div>
                                <div id="socialMediaFields" style="display: {{ old('research_category', $user->research_category ?? '') === 'socialMedia' ? 'block' : 'none' }}">
                                    @foreach (['facebook_url', 'instagram_url', 'youtube_url', 'tiktok_url', 'pinterest_url', 'medium'] as $field)
                                    <div class="mb-3">
                                        <label class="form-label">{{ ucwords(str_replace('_', ' ', $field)) }}</label>
                                        <input type="text" name="{{ $field }}" class="form-control"
                                            value="{{ old($field, $user->$field ?? '') }}"
                                            pattern="https?://.+"
                                            title="Enter a valid URL starting with http:// or https://">
                                        <span class="error-message">Enter a valid URL starting with http:// or https://.</span>
                                    </div>
                                    @endforeach
                                </div>
                                <div id="toolsTechFields" style="display: {{ old('research_category', $user->research_category ?? '') === 'toolsTech' ? 'block' : 'none' }}">
                                    <div class="mb-3">
                                        <label class="form-label">CMS Tools</label>
                                        <input type="text" name="cms_tools" class="form-control"
                                            value="{{ old('cms_tools', $user->cms_tools ?? '') }}">
                                        <span class="error-message">Enter valid CMS tools.</span>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">PHP Tools</label>
                                        <input type="text" name="php_tools" class="form-control"
                                            value="{{ old('php_tools', $user->php_tools ?? '') }}">
                                        <span class="error-message">Enter valid PHP tools.</span>
                                    </div>
                                </div>
                                <div id="seoFields" style="display: {{ old('research_category', $user->research_category ?? '') === 'seo' ? 'block' : 'none' }}">
                                    <div class="mb-3">
                                        <label class="form-label">SEO Details</label>
                                        <input type="text" name="seo_details" class="form-control"
                                            value="{{ old('seo_details', $user->seo_details ?? '') }}">
                                        <span class="error-message">Enter valid SEO details.</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Contact Information (New Accordion Item) -->
                    <!--<div class="accordion-item">-->
                    <!--    <h2 class="accordion-header" id="headingContact">-->
                    <!--        <button class="accordion-button collapsed" type="button"-->
                    <!--            data-bs-toggle="collapse" data-bs-target="#collapseContact"-->
                    <!--            aria-expanded="false" aria-controls="collapseContact">-->
                    <!--            Contact Information-->
                    <!--        </button>-->
                    <!--    </h2>-->
                    <!--    <div id="collapseContact" class="accordion-collapse collapse"-->
                    <!--        aria-labelledby="headingContact" data-bs-parent="#profileAccordion">-->
                    <!--        <div class="accordion-body">-->
                    <!--            <div class="mb-3">-->
                    <!--                <label class="form-label ">Phone Number</label>-->
                    <!--                <input type="tel" name="phone" class="form-control"-->
                    <!--                    value="{{ old('phone', $user->phone ?? '') }}"-->
                    <!--                    pattern="[0-9]{10}" title="Enter a valid 10-digit phone number" >-->
                    <!--                <span class="error-message">Enter a valid 10-digit phone number.</span>-->
                    <!--            </div>-->
                    <!--            <div class="mb-3">-->
                    <!--                <label class="form-label">Address</label>-->
                    <!--                <input type="text" name="address" class="form-control"-->
                    <!--                    value="{{ old('address', $user->address ?? '') }}"-->
                    <!--                    pattern=".{10,200}" title="Enter a valid address (10-200 characters)">-->
                    <!--                <span class="error-message">Enter a valid address (10-200 characters).</span>-->
                    <!--            </div>-->
                    <!--            <div class="mb-3">-->
                    <!--                <label class="form-label">Alternate Email</label>-->
                    <!--                <input type="email" name="alternate_email" class="form-control"-->
                    <!--                    value="{{ old('alternate_email', $user->alternate_email ?? '') }}"-->
                    <!--                    title="Enter a valid email address">-->
                    <!--                <span class="error-message">Enter a valid email address.</span>-->
                    <!--            </div>-->
                    <!--        </div>-->
                    <!--    </div>-->
                    <!--</div>-->

                    <!-- Navigation Buttons -->
                    <div class="mt-4 text-start">
                        <button type="submit" class="btn btn-primary">Update</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Dynamic Show/Hide Logic
function toggleCompanyFields(select) {
    const registered = document.getElementById('registeredFields');
    const nonRegistered = document.getElementById('nonRegisteredFields');
    const value = select.value;

    if (value === 'registered') {
        registered.style.display = 'block';
        nonRegistered.style.display = 'none';
        enableInputs(registered);
        disableInputs(nonRegistered);
    } else if (value === 'nonRegistered') {
        registered.style.display = 'none';
        nonRegistered.style.display = 'block';
        enableInputs(nonRegistered);
        disableInputs(registered);
    } else {
        registered.style.display = 'none';
        nonRegistered.style.display = 'none';
        disableInputs(registered);
        disableInputs(nonRegistered);
    }
}

function toggleResearchFields(select) {
    const options = ['paidCampaigns', 'socialMedia', 'toolsTech', 'seo'];
    options.forEach(option => {
        const section = document.getElementById(`${option}Fields`);
        if (select.value === option) {
            section.style.display = 'block';
            enableInputs(section);
        } else {
            section.style.display = 'none';
            disableInputs(section);
        }
    });
}

function enableInputs(container) {
    const inputs = container.querySelectorAll('input, select');
    inputs.forEach(input => input.disabled = false);
}

function disableInputs(container) {
    const inputs = container.querySelectorAll('input, select');
    inputs.forEach(input => input.disabled = true);
}

// Form Validation
function validateForm() {
    const form = document.getElementById('profileForm');
    const inputs = form.querySelectorAll('input[], select[]');
    let valid = true;

    inputs.forEach(input => {
        if (!input.checkValidity()) {
            input.classList.add('is-invalid');
            valid = false;
        } else {
            input.classList.remove('is-invalid');
        }
    });

    return valid;
}

// Initialize fields and validation
window.addEventListener('DOMContentLoaded', () => {
    const companyTypeSelect = document.querySelector('[name="company_type"]');
    const researchCategorySelect = document.querySelector('[name="research_category"]');

    if (companyTypeSelect) toggleCompanyFields(companyTypeSelect);
    if (researchCategorySelect) toggleResearchFields(researchCategorySelect);

    // Add event listener to form submission
    document.getElementById('profileForm').addEventListener('submit', (e) => {
        if (!validateForm()) {
            e.preventDefault();
        }
    });
});
</script>

<style>
.is-invalid {
    border-color: #dc3545;
}
.error-message {
    display: none;
    color: red;
    font-size: 0.85em;
}
input:invalid + .error-message,
select:invalid + .error-message {
    display: block;
}
</style>
@endsection