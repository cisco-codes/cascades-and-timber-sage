@extends('layouts.app')

@section('content')

  @if(have_posts())
    @while(have_posts()) @php(the_post())

      @if(have_rows('page_sections'))
        @while(have_rows('page_sections'))
          @php(the_row())

          @if(get_row_layout() == 'hero')
            @include('flexible.hero')
          @endif

          @if(get_row_layout() == 'logos')
            @include('flexible.logos')
          @endif

          @if(get_row_layout() == 'cards')
            @include('flexible.cards')
          @endif
          
          @if(get_row_layout() == 'cta_banner')
            @include('flexible.cta_banner')
          @endif          

        @endwhile
      @endif

    @endwhile
  @endif

@endsection