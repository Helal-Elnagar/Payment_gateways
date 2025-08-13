<section class="faq" id="faq-sec">
    <div class="container">
        <div class="titles-parent">
            <h4 class="sub-title">{{ __('intro_site.fqs') }}</h4>
            <h2
                data-aos="fade-zoom-in"
                data-aos-easing="ease-in-back"
                data-aos-delay="200"
                data-aos-offset="0"
                class="general-title"
            >
{{ __('intro_site.To provide better service, answer us the most Faq') }}
            </h2>
        </div>

        <div class="questions-parent">
            @foreach($fqs as $index => $item)
                <div class="main-question">
                    <div class="ques-details">
                        <div class="ques-num">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</div>
                        <h3 class="ques-text">
                            {{ $item->title }}
                        </h3>
                        <i class="fa-regular icon fa-plus"></i>
                    </div>
                    <div class="ques-answer">
                        {{ $item->description }}
                    </div>
                </div>
            @endforeach
        </div>

        <div class="readmore-holder">
          <a href="{{ route('site.fqs') }}" class="read-more">{{ __('intro_site.read_more') }}</a>

        </div>
    </div>
</section>
