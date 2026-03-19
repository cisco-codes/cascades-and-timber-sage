<!-- [ logos ] -->
<section class="logos">
  <div class="logos__inner">
    <h2 class="logos__title">{{ get_sub_field('section_title') }}</h2>

    <div class="logos__grid">

      @if(have_rows('companies'))
        @while(have_rows('companies'))
          @php(the_row())
          <div class="company">
            <h3 class="company_name">{{ get_sub_field('company_name') }}</h3>
          </div>
        @endwhile
      @endif



    </div>


  </div>
</section>