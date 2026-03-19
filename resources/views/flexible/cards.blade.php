<!-- [ cards ] -->
<section class="cards">
  <div class="cards__inner">
    <h2 class="cards__title">{{ get_sub_field('section_title') }}</h2>

    <div class="cards__grid">

      @if(have_rows('cards'))
        @while(have_rows('cards'))
          @php(the_row())
          <div class="cards__card">
            <div class="cards__icon">{{ get_sub_field('card_icon') }}</div>
            <h3 class="cards__card-title">{{ get_sub_field('card_title') }}</h3>
            <p class="cards__card-desc">{{ get_sub_field('card_description') }}</p>
          </div>
        @endwhile
      @endif
    </div>
  </div>
</section>