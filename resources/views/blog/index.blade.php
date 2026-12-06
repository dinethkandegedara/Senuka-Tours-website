@extends('blog.layouts.public', [
    'seoTitle' => $seoTitle,
    'metaDescription' => $metaDescription,
    'canonicalUrl' => $canonicalUrl,
])

@push('styles')
<style>
   .tp-blog-3-item .tp-blog-thumb img {
      height: 260px;
      object-fit: cover;
   }
   .tp-blog-card-excerpt {
      color: var(--tp-grey-1, #5f556a);
      font-size: 15px;
      line-height: 1.6;
      margin-top: 10px;
      margin-bottom: 0;
   }
   .tp-blog-archive-search {
      max-width: 480px;
      margin: 0 auto 30px auto;
   }
</style>
@endpush

@section('content')
<!-- breadcrumb-area-start -->
<div class="tp-breadcrumb-area tp-breadcrumb-ptb tp-breadcrumb-overly bg-position" data-background="{{ asset('assets/img/breadcrumb/bg-9.jpg') }}">
   <div class="container">
      <div class="row">
         <div class="col-12">
            <div class="tp-breadcrumb-wrap text-center">
               <h1 class="tp-breadcrumb-title fs-112 text-center mb-0">
                  @if(isset($activeCategory) && $activeCategory)
                     {{ $activeCategory->name }}
                  @elseif(isset($activeTag) && $activeTag)
                     #{{ $activeTag->name }}
                  @else
                     Blog Grid
                  @endif
               </h1>
            </div>
         </div>
      </div>
   </div>
</div>
<!-- breadcrumb-area-end -->

<!-- tp-blog-area-start -->
<div class="tp-blog-area tp-tour-ptb tp-animate-tab pt-140 pb-140">
   <div class="container">
      <div class="row">
         <div class="col-xl-12">
            <div class="tp-blog-grid-tab mb-50 text-center">
               <div class="tp-about-section-title p-relative pb-25">
                  <h2 class="tp-section-title fs-32 fw-600 wow fadeInUp" data-wow-duration=".9s" data-wow-delay=".4s">
                     @if(isset($activeCategory) && $activeCategory)
                        {{ $activeCategory->name }}
                     @elseif(isset($activeTag) && $activeTag)
                        Articles Tagged "{{ $activeTag->name }}"
                     @else
                        Travel articles
                     @endif
                  </h2>
                  <p>
                     @if(isset($activeCategory) && $activeCategory && $activeCategory->description)
                        {{ $activeCategory->description }}
                     @elseif(isset($activeTag) && $activeTag && $activeTag->description)
                        {{ $activeTag->description }}
                     @else
                        Our expert travel guides bring every destination in Sri Lanka to life.
                     @endif
                  </p>
               </div>

               <!-- Functional Archive Search Form -->
               @php
                  $archiveFormAction = isset($activeCategory) && $activeCategory
                     ? route('blog.category', $activeCategory->slug)
                     : (isset($activeTag) && $activeTag ? route('blog.tag', $activeTag->slug) : route('blog.index'));
               @endphp
               <div class="tp-blog-archive-search">
                  <div class="sidebar-search">
                     <form action="{{ $archiveFormAction }}" method="GET">
                        <div class="sidebar-search-input p-relative">
                           <input type="text" name="search" value="{{ $search }}" placeholder="Search travel articles...">
                           <button type="submit" aria-label="Search blog">
                              <svg width="15" height="15" viewBox="0 0 15 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                                 <path d="M6.50041 12.4999C9.81435 12.4999 12.5008 9.81363 12.5008 6.49995C12.5008 3.18627 9.81435 0.5 6.50041 0.5C3.18648 0.5 0.5 3.18627 0.5 6.49995C0.5 9.81363 3.18648 12.4999 6.50041 12.4999Z" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" />
                                 <path d="M14.5002 14.5L11.5 11.5" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" />
                              </svg>
                           </button>
                        </div>
                     </form>
                  </div>
                  @if($search !== '')
                     <div class="mt-10">
                        <span class="text-muted">Showing results for <strong>"{{ $search }}"</strong> ({{ $posts->total() }})</span>
                        <a href="{{ $archiveFormAction }}" class="ms-2 text-decoration-underline" style="color: #144230; font-weight: 600;">Clear search</a>
                     </div>
                  @endif
               </div>

               <!-- Dynamic Database Category Navigation -->
               <div class="tp-tour-tab">
                  <ul>
                     <li class="nav-tab-item">
                        <a href="{{ route('blog.index', $search !== '' ? ['search' => $search] : []) }}"
                           class="{{ (empty($activeCategory) && empty($activeTag)) ? 'active' : '' }}">All Posts</a>
                     </li>
                     @foreach($categories as $category)
                        <li class="nav-tab-item">
                           <a href="{{ route('blog.category', array_merge(['slug' => $category->slug], $search !== '' ? ['search' => $search] : [])) }}"
                              class="{{ (isset($activeCategory) && $activeCategory && $activeCategory->id === $category->id) ? 'active' : '' }}">
                              {{ $category->name }}
                           </a>
                        </li>
                     @endforeach
                  </ul>
               </div>
            </div>
         </div>
      </div>

      <div class="row">
         <div class="col-12">
            <div class="tab-content p-relative">
               <div class="tab-pane active">
                  <div class="row">
                     @forelse($posts as $post)
                        <div class="col-xl-4 col-lg-6 col-md-6">
                           <div class="tp-blog-item tp-blog-3-item mb-30">
                              <div class="tp-blog-thumb fix mb-30">
                                 <a href="{{ route('blog.show', $post->slug) }}" class="d-block">
                                    <img class="w-100" src="{{ $post->featured_image_url }}" alt="{{ $post->title }}">
                                 </a>
                              </div>
                              <div class="tp-blog-content">
                                 <div class="tp-blog-meta-wrap d-flex flex-wrap align-items-center mb-15">
                                    @if($post->category)
                                       <a href="{{ route('blog.category', $post->category->slug) }}" class="tp-blog-category">
                                          {{ $post->category->name }}
                                       </a>
                                    @endif
                                    <div class="tp-blog-meta">
                                       <span>{{ ($post->published_at ?? $post->created_at)->format('M d, Y') }}</span>
                                       <span>{{ $post->author?->name ?? 'Senuka Tours' }}</span>
                                    </div>
                                 </div>
                                 <h3 class="tp-blog-title fw-600">
                                    <a href="{{ route('blog.show', $post->slug) }}">{{ $post->title }}</a>
                                 </h3>
                                 <p class="tp-blog-card-excerpt">{{ Str::limit($post->excerpt, 125) }}</p>
                              </div>
                           </div>
                        </div>
                     @empty
                        <div class="col-12 text-center py-5">
                           <h3 class="fw-600 mb-15">No Travel Articles Found</h3>
                           <p class="mb-25 text-muted">We couldn't find any published blog posts matching your current selection.</p>
                           <a href="{{ route('blog.index') }}" class="tp-btn">View All Articles</a>
                        </div>
                     @endforelse

                     @if($posts->hasPages())
                        <div class="col-lg-12">
                           {{ $posts->links('blog.partials.pagination') }}
                        </div>
                     @endif
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
</div>
<!-- tp-blog-area-end -->
@endsection
