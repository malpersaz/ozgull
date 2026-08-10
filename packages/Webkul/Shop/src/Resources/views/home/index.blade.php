@php
    $channel = core()->getCurrentChannel();
@endphp

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

@push('styles')
    <style>
        /* Sosyal Medya Yan Çubuğu Stilleri */
        .social-sidebar {
            position: fixed;
            right: 0;
            top: 50%;
            transform: translateY(-50%);
            z-index: 1000;
            background: #fff;
            border-radius: 15px 0 0 15px;
            box-shadow: -5px 0 20px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .social-sidebar:hover {
            box-shadow: -8px 0 30px rgba(0, 0, 0, 0.15);
        }

        .social-item {
            display: block;
            width: 60px;
            height: 60px;
            text-align: center;
            line-height: 60px;
            text-decoration: none;
            color: #fff;
            font-size: 24px;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .social-item:hover {
            width: 200px;
            padding-right: 20px;
        }

        .social-text {
            position: absolute;
            left: 70px;
            top: 50%;
            transform: translateY(-50%);
            white-space: nowrap;
            opacity: 0;
            font-size: 14px;
            font-weight: 500;
            transition: opacity 0.3s ease 0.1s;
        }

        .social-item:hover .social-text {
            opacity: 1;
        }

        /* Sosyal Medya Renkleri */
        .whatsapp { background: linear-gradient(135deg, #25D366, #128C7E); }
        .phone { background: linear-gradient(135deg, #007bff, #0056b3); }
        .email { background: linear-gradient(135deg, #EA4335, #D33B2C); }
        .facebook { background: linear-gradient(135deg, #1877F2, #166FE5); }
        .instagram { background: linear-gradient(135deg, #E4405F, #833AB4, #F77737); }
        .twitter { background: linear-gradient(135deg, #1DA1F2, #0d8bd9); }
        .youtube { background: linear-gradient(135deg, #FF0000, #CC0000); }

        @media (max-width: 768px) {
            .social-sidebar {
                right: -10px;
                transform: translateY(-50%) scale(0.9);
            }

            .social-item {
                width: 50px;
                height: 50px;
                line-height: 50px;
                font-size: 20px;
            }
        }
    </style>
@endpush

<!-- SEO Meta Content -->
@push ('meta')
    <meta
        name="title"
        content="{{ $channel->home_seo['meta_title'] ?? '' }}"
    />

    <meta
        name="description"
        content="{{ $channel->home_seo['meta_description'] ?? '' }}"
    />

    <meta
        name="keywords"
        content="{{ $channel->home_seo['meta_keywords'] ?? '' }}"
    />
@endPush

@push('scripts')
    @if(! empty($categories))
        <script>
            localStorage.setItem('categories', JSON.stringify(@json($categories)));
        </script>
    @endif
@endpush

<x-shop::layouts>
    <!-- Page Title -->
    <x-slot:title>
        {{  $channel->home_seo['meta_title'] ?? '' }}
    </x-slot>

    <!-- Loop over the theme customization -->
    @foreach ($customizations as $customization)
        @php ($data = $customization->options) @endphp

        <!-- Static Content -->
        @switch ($customization->type)
            @case ($customization::IMAGE_CAROUSEL)
                <!-- Image Carousel -->
                <x-shop::carousel
                    :options="$data"
                    aria-label="{{ trans('shop::app.home.index.image-carousel') }}"
                />

                @break
            @case ($customization::STATIC_CONTENT)
                <!-- Push Style -->
                @if (! empty($data['css']))
                    @push ('styles')
                        <style>
                            {!! $data['css'] !!}
                        </style>
                    @endpush
                @endif

                <!-- Render HTML -->
                @if (! empty($data['html']))
                    {!! $data['html'] !!}
                @endif

                @break
            @case ($customization::CATEGORY_CAROUSEL)
                <!-- Categories carousel -->
                <x-shop::categories.carousel
                    :title="$data['title'] ?? ''"
                    :src="route('shop.api.categories.index', $data['filters'] ?? [])"
                    :navigation-link="route('shop.home.index')"
                    aria-label="{{ trans('shop::app.home.index.categories-carousel') }}"
                />

                @break
            @case ($customization::PRODUCT_CAROUSEL)
                <!-- Product Carousel -->
                <x-shop::products.carousel
                    :title="$data['title'] ?? ''"
                    :src="route('shop.api.products.index', $data['filters'] ?? [])"
                    :navigation-link="route('shop.search.index', $data['filters'] ?? [])"
                    aria-label="{{ trans('shop::app.home.index.product-carousel') }}"
                />

                @break
        @endswitch
    @endforeach

    <div class="social-sidebar">
        <a href="https://wa.me/9005425536347?text=Merhaba%2C%20ürünleriniz%20hakkında%20bilgi%20almak%20istiyorum" 
           class="social-item whatsapp" 
           target="_blank" 
           title="WhatsApp ile Mesaj Gönder">
            <i class="fab fa-whatsapp"></i>
            <span class="social-text">WhatsApp</span>
        </a>

        <a href="tel:+9005425536347" 
           class="social-item phone" 
           title="Telefon ile Ara">
            <i class="fas fa-phone"></i>
            <span class="social-text">Ara</span>
        </a>

        <a href="mailto:info@siteniz.com?subject=İletişim&body=Merhaba%2C" 
           class="social-item email" 
           title="Email Gönder">
            <i class="fas fa-envelope"></i>
            <span class="social-text">Email</span>
        </a>

        <a href="https://facebook.com/sayfaniz" 
           class="social-item facebook" 
           target="_blank" 
           title="Facebook">
            <i class="fab fa-facebook-f"></i>
            <span class="social-text">Facebook</span>
        </a>

        <a href="https://www.instagram.com/ozgulyatakk?igsh=NW4wY3RteHFycnVn" 
           class="social-item instagram" 
           target="_blank" 
           title="Instagram">
            <i class="fab fa-instagram"></i>
            <span class="social-text">Instagram</span>
        </a>
    </div>
</x-shop::layouts>
