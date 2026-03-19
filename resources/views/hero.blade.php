<section class="hero">
  <h1 class="hero__headline">
    {{ get_sub_field('hero_headline') }}
  </h1>
  <p class="hero__sub">
    {{ get_sub_field('hero_subheadline') }}
  </p>
  @if(get_sub_field('button_label'))
    <a class="hero__btn" href="{{ get_sub_field('button_url') }}">
      {{ get_sub_field('button_label') }}
    </a>
  @endif
</section>