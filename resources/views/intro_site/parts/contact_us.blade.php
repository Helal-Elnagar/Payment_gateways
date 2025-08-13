<section class="contact" id="contact-sec">
    <div class="container">
        <div class="titles-parent">
            <h4 class="sub-title">{{ __('intro_site.cantact_us') }}</h4>
            <h2
                class="general-title"
                data-aos="fade-down"
                data-aos-easing="ease-in"
                data-aos-duration="400"
            >
                {{ $settings['contact_title'] ?? __('intro_site.contact_us_title') }}
            </h2>
        </div>
        <div class="contact-content">
            <div class="form-div">
                <p class="text">
                    {{ __('intro_site.contact_form_hint') }}

                    {{-- {{ $settings['contact_text'] ?? '' }} --}}
                </p>
                <form class="myform" action="{{ url('send-message') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="inputs">
                        <input type="text" name="name" placeholder="{{ __('site.name') }}*" />
                        <input type="text" name="phone" placeholder="{{ __('site.phone') }}*" />
                        <select class="myselect" name="city">
                            <option disabled selected value="">{{ __('site.city') }}*</option>
                            @foreach($cities as $city)
                                <option value="{{ $city->id }}">{{ $city->name }}</option>
                            @endforeach
                        </select>
                        <input type="email" name="email" placeholder="{{ __('site.email') }}*" />
                        <textarea placeholder="{{ __('site.write_here') }}*" name="message"></textarea>
                    </div>
                    <div class="submit-holder">
                        <button>{{ __('site.send_message') }}</button>
                    </div>
                </form>
            </div>

            <div class="social-div">
                <h3 class="head">{{ __('intro_site.contact_info') }}</h3>
                <div class="social-items">
                    <div class="item">
                        <div class="d-flex text-icon">
                            <i class="fa-regular fa-mobile icon"></i>
                            <span class="text">{{ __('site.phone') }}</span>
                        </div>
                        <a href="tel:{{ $settings['phone'] ?? '' }}" class="item-val phone-val">
                            {{ $settings['phone'] ?? '' }}
                        </a>
                    </div>
                    <div class="item">
                        <div class="d-flex text-icon">
                            <i class="fa-brands fa-whatsapp icon"></i>
                            <span class="text">{{ __('site.whatsapp') }}</span>
                        </div>
                        <a href="https://wa.me/{{ $settings['whatsapp'] ?? '' }}" class="item-val phone-val">
                            {{ $settings['whatsapp'] ?? '' }}
                        </a>
                    </div>
                    <div class="item">
                        <div class="d-flex text-icon">
                            <i class="fa-regular fa-envelope icon"></i>
                            <span class="text">{{ __('site.email') }}</span>
                        </div>
                        <a href="mailto:{{ $settings['email'] ?? '' }}" class="item-val">
                            {{ $settings['email'] ?? '' }}
                        </a>
                    </div>
                </div>
                <div class="social-icons">
                    @foreach($socials as $social)
                        <a href="{{ $social->link }}" target="_blank">
                            <i class="{{ $social->icon }} icon"></i>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

{{-- إضافة سكريبت الـ toastr والـ Ajax --}}
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="//cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<script>
    toastr.options = {
        "closeButton": true,
        "progressBar": true,
        "positionClass": "toast-top-right",
        "timeOut": "5000"
    };

    $(document).on('submit','.send-message,.myform',function (e) {
        e.preventDefault();
        var form = $(this);
        var url = form.attr('action');
        $.ajax({
            url: url,
            method: 'post',
            data: new FormData(form[0]),
            dataType:'json',
            processData: false,
            contentType: false,
            success: function(response){
                $('.error_meassages').remove();
                toastr.success(response.message);
                form[0].reset();
            },
            error: function (xhr) {
                $('.error_meassages').remove();
                if(xhr.responseJSON && xhr.responseJSON.errors) {
                    $.each(xhr.responseJSON.errors, function(key,value) {
                        form.find('[name=' + key + ']').after(
                            '<small class="form-text error_meassages text-danger">' + value + '</small>'
                        );
                    });
                }
            },
        });
    });
</script>
