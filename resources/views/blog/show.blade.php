@extends('blog.layouts.public', [
    'seoTitle' => $post->effective_seo_title,
    'metaDescription' => $post->effective_meta_description,
    'metaKeywords' => $post->meta_keywords,
    'canonicalUrl' => $post->effective_canonical_url,
    'ogType' => 'article',
    'ogTitle' => $post->effective_seo_title,
    'ogDescription' => $post->effective_meta_description,
    'ogImage' => $post->featured_image_url,
    'headerExtraClass' => 'tp-header-border',
    'isPreview' => $isPreview ?? false,
    'isUnsavedPreview' => $isUnsavedPreview ?? false,
])

@section('head_meta')
   @if($post->published_at)
   <meta property="article:published_time" content="{{ $post->published_at->toIso8601String() }}">
   @endif
   @if($post->updated_at)
   <meta property="article:modified_time" content="{{ $post->updated_at->toIso8601String() }}">
   @endif
   @if($post->category)
   <meta property="article:section" content="{{ $post->category->name }}">
   @endif
   @if($post->author)
   <meta property="article:author" content="{{ $post->author->name }}">
   @endif
@endsection

@push('styles')
<style>
   .postbox-rich-content h2,
   .postbox-rich-content h3 {
      font-size: 28px;
      font-weight: 600;
      color: var(--tp-common-black, #071516);
      margin-top: 32px;
      margin-bottom: 16px;
      line-height: 1.3;
   }
   .postbox-rich-content h4,
   .postbox-rich-content h5 {
      font-size: 21px;
      font-weight: 600;
      color: var(--tp-common-black, #071516);
      margin-top: 24px;
      margin-bottom: 12px;
   }
   .postbox-rich-content p {
      margin-bottom: 22px;
      line-height: 1.8;
      color: var(--tp-grey-1, #5f556a);
      font-size: 16px;
   }
   .postbox-rich-content ul,
   .postbox-rich-content ol {
      margin-bottom: 24px;
      padding-left: 24px;
      color: var(--tp-grey-1, #5f556a);
   }
   .postbox-rich-content li {
      margin-bottom: 10px;
      line-height: 1.7;
   }
   .postbox-rich-content blockquote {
      background: #f4f8f6;
      border-left: 4px solid #144230;
      padding: 24px 28px;
      border-radius: 0 12px 12px 0;
      margin: 30px 0;
      font-style: italic;
      color: #071516;
   }
   .postbox-rich-content blockquote p:last-child {
      margin-bottom: 0;
   }
   .postbox-rich-content img {
      max-width: 100%;
      height: auto;
      border-radius: 12px;
      margin: 24px 0;
   }
   .postbox-rich-content table {
      width: 100%;
      border-collapse: collapse;
      margin: 24px 0;
   }
   .postbox-rich-content table th,
   .postbox-rich-content table td {
      border: 1px solid #e5e7eb;
      padding: 12px 16px;
      text-align: left;
   }
   .postbox-rich-content table th {
      background-color: #f4f8f6;
      color: #144230;
      font-weight: 600;
   }
   .rc-post-thumb img {
      width: 80px;
      height: 80px;
      object-fit: cover;
      border-radius: 8px;
   }
   .tp-blog-two-thumb img {
      width: 100%;
      height: 250px;
      object-fit: cover;
   }
</style>
@endpush

@section('content')
@php
   $shareUrl = urlencode($post->effective_canonical_url);
   $shareTitle = urlencode($post->title);
   $keywords = array_filter(array_map('trim', explode(',', (string) $post->meta_keywords)));
@endphp

<!-- tp-blog-details-area-start -->
<div class="tp-blog-area tp-tour-ptb-2 pt-80 pb-100">
   <div class="container">
      <div class="row">
         <div class="col-xxl-9 col-xl-8">
            <div class="postbox-details-main-wrap mb-40 pr-135">
               <div class="postbox-details-info-wrap mb-45">
                  <div class="tp-blog-meta-wrap d-flex flex-wrap align-items-center mb-15">
                     @if($post->category)
                        <a href="{{ route('blog.category', $post->category->slug) }}" class="tp-blog-category">
                           {{ $post->category->name }}
                        </a>
                     @endif
                     <div class="tp-blog-meta">
                        <span>{{ ($post->published_at ?? now())->format('M d, Y') }}</span>
                        <span>{{ $post->reading_time }}</span>
                     </div>
                  </div>
                  <h1 class="postbox-title mb-30">{{ $post->title }}</h1>
                  <div class="postbox-details-social-wrap d-flex align-items-center justify-content-between flex-wrap gap-3">
                     <div class="d-flex align-items-center">
                        <div class="tp-testimonial-user d-flex align-items-center mr-15">
                           <img src="{{ asset('assets/img/testimonial/avatar.png') }}" alt="{{ $post->author?->name ?? 'Senuka Tours' }}">
                        </div>
                        <div class="tp-testimonial-avatar-info">
                           <h3 class="tp-testimonial-avatar-title">{{ $post->author?->name ?? 'Senuka Tours Editorial' }}</h3>
                           <span class="tp-testimonial-avatar-pos">
                              {{ ($post->author && $post->author->isSuperAdmin()) ? 'Senior Travel Editor' : 'Sri Lanka Travel Specialist' }}
                           </span>
                        </div>
                     </div>
                     <div class="postbox-social tp-bounce d-flex align-items-center gap-1">
                        <a href="https://www.facebook.com/sharer/sharer.php?u={{ $shareUrl }}" target="_blank" rel="noopener noreferrer" aria-label="Share on Facebook">
                           <svg width="9" height="17" viewBox="0 0 9 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                              <path d="M9 0H6.54545C5.46048 0 4.41994 0.447767 3.65275 1.2448C2.88555 2.04183 2.45455 3.12283 2.45455 4.25V6.8H0V10.2H2.45455V17H5.72727V10.2H8.18182L9 6.8H5.72727V4.25C5.72727 4.02457 5.81347 3.80837 5.96691 3.64896C6.12035 3.48955 6.32846 3.4 6.54545 3.4H9V0Z" fill="currentColor" />
                           </svg>
                           <span></span>
                        </a>
                        <a href="https://twitter.com/intent/tweet?url={{ $shareUrl }}&text={{ $shareTitle }}" target="_blank" rel="noopener noreferrer" aria-label="Share on X">
                           <svg width="17" height="16" viewBox="0 0 17 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                              <path d="M13.3885 0H15.9953L10.3002 6.77744L17 16H11.7541L7.64539 10.4066L2.94405 16H0.335697L6.42711 8.75077L0 0H5.37904L9.09299 5.11262L13.3885 0ZM12.4736 14.3754H13.918L4.59417 1.53928H3.04413L12.4736 14.3754Z" fill="currentColor" />
                           </svg>
                           <span></span>
                        </a>
                        <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ $shareUrl }}" target="_blank" rel="noopener noreferrer" aria-label="Share on LinkedIn">
                           <svg width="17" height="16" viewBox="0 0 17 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                              <path d="M11.7875 5.05225C13.1277 5.05225 14.413 5.58459 15.3607 6.53218C16.3083 7.47977 16.8407 8.76497 16.8407 10.1051V16H13.4719V10.1051C13.4719 9.65836 13.2945 9.22996 12.9786 8.9141C12.6627 8.59824 12.2343 8.42079 11.7875 8.42079C11.3408 8.42079 10.9124 8.59824 10.5965 8.9141C10.2806 9.22996 10.1031 9.65836 10.1031 10.1051V16H6.73438V10.1051C6.73438 8.76497 7.26676 7.47977 8.21441 6.53218C9.16206 5.58459 10.4474 5.05225 11.7875 5.05225Z" fill="currentColor" />
                              <path d="M3.36877 5.89188H0V15.9975H3.36877V5.89188Z" fill="currentColor" />
                              <path d="M1.68439 3.36854C2.61465 3.36854 3.36877 2.61447 3.36877 1.68427C3.36877 0.754073 2.61465 0 1.68439 0C0.754126 0 0 0.754073 0 1.68427C0 2.61447 0.754126 3.36854 1.68439 3.36854Z" fill="currentColor" />
                           </svg>
                           <span></span>
                        </a>
                     </div>
                  </div>
               </div>

               <div class="postbox-wrapper">
                  <div class="postbox-details-text mb-45">
                     <div class="postbox-details-thumb mb-40">
                        <img class="w-100" src="{{ $post->featured_image_url }}" alt="{{ $post->title }}">
                     </div>
                     @if(!empty($post->excerpt))
                        <p class="fw-500 fs-18 mb-30" style="color: #144230; line-height: 1.7;">
                           {{ $post->excerpt }}
                        </p>
                     @endif
                     <div class="postbox-rich-content">
                        {!! $post->content !!}
                     </div>
                  </div>

                  <!-- Tags & Share -->
                  <div class="postbox-details-tag-wrap d-flex align-items-center justify-content-between flex-wrap gap-3">
                     <div class="tagcloud">
                        @if($post->activeTags && $post->activeTags->isNotEmpty())
                           @foreach($post->activeTags as $tag)
                              <a href="{{ route('blog.tag', $tag->slug) }}">#{{ $tag->name }}</a>
                           @endforeach
                        @elseif($post->category)
                           <a href="{{ route('blog.category', $post->category->slug) }}">{{ $post->category->name }}</a>
                        @endif
                     </div>
                     <div class="postbox-social tp-bounce d-flex align-items-center gap-1">
                        <a href="https://www.facebook.com/sharer/sharer.php?u={{ $shareUrl }}" target="_blank" rel="noopener noreferrer" aria-label="Share on Facebook">
                           <svg width="9" height="15" viewBox="0 0 9 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                              <path d="M8.0447 0H5.85069C4.88088 0 3.95079 0.383236 3.26503 1.0654C2.57927 1.74756 2.19401 2.67278 2.19401 3.6375V5.82H0V8.73H2.19401V14.55H5.11936V8.73H7.31337L8.0447 5.82H5.11936V3.6375C5.11936 3.44456 5.19641 3.25951 5.33356 3.12308C5.47071 2.98665 5.65673 2.91 5.85069 2.91H8.0447V0Z" fill="currentColor" />
                           </svg>
                           <span></span>
                        </a>
                        <a href="https://twitter.com/intent/tweet?url={{ $shareUrl }}&text={{ $shareTitle }}" target="_blank" rel="noopener noreferrer" aria-label="Share on X">
                           <svg width="17" height="16" viewBox="0 0 17 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                              <path d="M13.3885 0H15.9953L10.3002 6.77744L17 16H11.7541L7.64539 10.4066L2.94405 16H0.335697L6.42711 8.75077L0 0H5.37904L9.09299 5.11262L13.3885 0ZM12.4736 14.3754H13.918L4.59417 1.53928H3.04413L12.4736 14.3754Z" fill="currentColor" />
                           </svg>
                           <span></span>
                        </a>
                     </div>
                  </div>

                  <!-- Dynamic Previous / Next Post Navigation -->
                  @if($previousPost || $nextPost)
                  <div class="postbox-details-navigation-wrap mb-25 mt-50">
                     <div class="row">
                        <div class="col-lg-6 col-md-6">
                           @if($previousPost)
                           <div class="postbox-details-navigation mb-30">
                              <a href="{{ route('blog.show', $previousPost->slug) }}">
                                 <span>
                                    <svg class="mr-5" width="5" height="9" viewBox="0 0 5 9" fill="none" xmlns="http://www.w3.org/2000/svg">
                                       <path d="M4.5 8.5L0.5 4.5L4.5 0.5" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                    Previous Article
                                 </span>
                                 <h4 class="postbox-details-navigation-title">{{ Str::limit($previousPost->title, 52) }}</h4>
                              </a>
                           </div>
                           @endif
                        </div>
                        <div class="col-lg-6 col-md-6">
                           @if($nextPost)
                           <div class="postbox-details-navigation mb-30 text-md-end">
                              <a href="{{ route('blog.show', $nextPost->slug) }}">
                                 <span>
                                    Next Article
                                    <svg class="ml-5" width="5" height="9" viewBox="0 0 5 9" fill="none" xmlns="http://www.w3.org/2000/svg">
                                       <path d="M0.5 0.5L4.5 4.5L0.5 8.5" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                 </span>
                                 <h4 class="postbox-details-navigation-title">{{ Str::limit($nextPost->title, 52) }}</h4>
                              </a>
                           </div>
                           @endif
                        </div>
                     </div>
                  </div>
                  @endif

                  <!-- Dynamic Author Bio Box -->
                  <div class="tp-postbox-details-author mb-40 mt-40">
                     <div class="postbox-details-author d-flex align-items-start">
                        <div class="postbox-details-author-img mr-30">
                           <img src="{{ asset('assets/img/blog/postbox/image.png') }}" alt="{{ $post->author?->name ?? 'Senuka Tours' }}">
                        </div>
                        <div class="postbox-details-author-info">
                           <div class="postbox-details-author-content">
                              <span>About Author</span>
                              <h4 class="postbox-details-author-name">{{ $post->author?->name ?? 'Senuka Tours Editorial' }}</h4>
                              <p>Dedicated to sharing authentic Sri Lankan travel experiences, local cultural insights, sustainable wildlife adventures, and practical destination guides for curious travelers worldwide.</p>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>

         <!-- Sidebar -->
         <div class="col-xxl-3 col-xl-4">
            <div class="sidebar-wrapper mb-40">
               <!-- Search Widget -->
               <div class="sidebar-widget mb-45">
                  <div class="sidebar-search">
                     <form action="{{ route('blog.index') }}" method="GET">
                        <div class="sidebar-search-input p-relative">
                           <input type="text" name="search" value="{{ request('search') }}" placeholder="Search articles...">
                           <button type="submit" aria-label="Search">
                              <svg width="15" height="15" viewBox="0 0 15 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                                 <path d="M6.50041 12.4999C9.81435 12.4999 12.5008 9.81363 12.5008 6.49995C12.5008 3.18627 9.81435 0.5 6.50041 0.5C3.18648 0.5 0.5 3.18627 0.5 6.49995C0.5 9.81363 3.18648 12.4999 6.50041 12.4999Z" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" />
                                 <path d="M14.5002 14.5L11.5 11.5" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" />
                              </svg>
                           </button>
                        </div>
                     </form>
                  </div>
               </div>

               <!-- Dynamic Categories Widget -->
               <div class="sidebar-widget mb-45">
                  <h3 class="sidebar-widget-title mb-30">Categories</h3>
                  <div class="sidebar-widget-category">
                     <ul>
                        @foreach($categories as $category)
                           <li>
                              <a class="d-flex align-items-center justify-content-between"
                                 href="{{ route('blog.category', $category->slug) }}"
                                 style="{{ ($post->category && $post->category->id === $category->id) ? 'color: #144230; font-weight: 600;' : '' }}">
                                 {{ $category->name }}
                                 <span>{{ str_pad((string) ($category->published_posts_count ?? 0), 2, '0', STR_PAD_LEFT) }}</span>
                              </a>
                           </li>
                        @endforeach
                     </ul>
                  </div>
               </div>

               <!-- Dynamic Recent / Latest Posts Widget -->
               @if($recentPosts->isNotEmpty())
               <div class="sidebar-widget mb-45">
                  <h3 class="sidebar-widget-title mb-30">Latest Posts</h3>
                  <div class="rc-post-wrap">
                     @foreach($recentPosts as $recent)
                        <div class="rc-post d-flex align-items-center">
                           <div class="rc-post-thumb">
                              <a href="{{ route('blog.show', $recent->slug) }}">
                                 <img src="{{ $recent->featured_image_url }}" alt="{{ $recent->title }}">
                              </a>
                           </div>
                           <div class="rc-post-content">
                              @if($recent->category)
                                 <div class="rc-post-category">
                                    <a href="{{ route('blog.category', $recent->category->slug) }}">{{ $recent->category->name }}</a>
                                 </div>
                              @endif
                              <h3 class="rc-post-title">
                                 <a href="{{ route('blog.show', $recent->slug) }}">{{ Str::limit($recent->title, 48) }}</a>
                              </h3>
                              <div class="rc-post-meta tp-blog-meta d-flex flex-wrap align-items-center">
                                 <span>{{ ($recent->published_at ?? $recent->created_at)->format('M d, Y') }}</span>
                                 <span>{{ $recent->reading_time }}</span>
                              </div>
                           </div>
                        </div>
                     @endforeach
                  </div>
               </div>
               @endif

               <!-- Dynamic Popular Tags Widget -->
               <div class="sidebar-widget">
                  <h3 class="sidebar-widget-title mb-30">Popular Tags</h3>
                  <div class="sidebar-widget-content">
                     <div class="tagcloud">
                        @forelse(($popularTags ?? collect()) as $popTag)
                           <a href="{{ route('blog.tag', $popTag->slug) }}">{{ $popTag->name }}</a>
                        @empty
                           @foreach($categories as $category)
                              <a href="{{ route('blog.category', $category->slug) }}">{{ $category->name }}</a>
                           @endforeach
                        @endforelse
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
</div>
<!-- tp-blog-details-area-end -->

<!-- Related Posts Section -->
@if($relatedPosts->isNotEmpty())
<div class="tp-blog-area pb-100 p-relative">
   <img class="tp-blog-two-shape tptranslateY2" src="{{ asset('assets/img/blog/two/shape.png') }}" alt="">
   <div class="container">
      <div class="row">
         <div class="col-lg-12">
            <div class="tp-blog-section-title mb-50">
               <h2 class="tp-section-title fs-32">Related Travel Articles</h2>
            </div>
         </div>
         @foreach($relatedPosts as $index => $related)
            <div class="col-xl-4 col-lg-6 col-md-6">
               <div class="tp-blog-two-item p-relative mb-40 wow fadeInUp" data-wow-duration=".9s" data-wow-delay=".{{ ($index + 1) * 2 + 1 }}s">
                  <div class="tp-blog-two-thumb p-relative">
                     <a href="{{ route('blog.show', $related->slug) }}">
                        <img src="{{ $related->featured_image_url }}" alt="{{ $related->title }}">
                     </a>
                     @if($related->category)
                        <span class="tp-blog-category">{{ $related->category->name }}</span>
                     @endif
                  </div>
                  <div class="tp-blog-content">
                     <div class="tp-blog-meta-wrap mb-10">
                        <div class="tp-blog-meta d-flex flex-wrap align-items-center">
                           <span>{{ ($related->published_at ?? $related->created_at)->format('M d, Y') }}</span>
                           <span>{{ $related->author?->name ?? 'Senuka Tours' }}</span>
                        </div>
                     </div>
                     <h3 class="tp-blog-title fw-600 mb-10">
                        <a href="{{ route('blog.show', $related->slug) }}">{{ $related->title }}</a>
                     </h3>
                     <a href="{{ route('blog.show', $related->slug) }}" class="tp-btn-solid">Read article
                        <svg width="11" height="10" viewBox="0 0 11 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                           <path d="M9.07141 4.67188L0.750023 4.67187" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                           <path d="M5.68092 8.59474C5.68092 8.59474 9.37927 5.70593 9.37927 4.67232C9.37928 3.63872 5.68086 0.75 5.68086 0.75" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                     </a>
                  </div>
               </div>
            </div>
         @endforeach
      </div>
   </div>
</div>
@endif
@endsection
