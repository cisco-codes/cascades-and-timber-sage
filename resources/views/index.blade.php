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

        @endwhile
      @endif

    @endwhile
  @endif

@endsection