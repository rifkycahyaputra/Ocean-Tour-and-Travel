<?php

it('shows the verified founding year and five milestones with local photographs in both languages', function (string $locale, array $titles, string $story): void {
    $response = $this->get("/{$locale}/about")->assertOk()
        ->assertSee($story)
        ->assertSeeInOrder($titles)
        ->assertDontSee('2009')
        ->assertDontSee('15+')
        ->assertDontSee('25000')
        ->assertDontSee('images.unsplash.com');

    $response->assertSeeInOrder(array_map(
        fn (int $year): string => 'datetime="'.$year.'"',
        [2018, 2020, 2022, 2024, 2026],
    ), false);
    $response->assertSeeInOrder(array_map(
        fn (int $year): string => "/img/about/milestone-{$year}.webp",
        [2018, 2020, 2022, 2024, 2026],
    ));
    $response->assertSee('/img/about/coast.webp')->assertSee('/img/about/rice-terraces.webp');
})->with([
    'Indonesian' => ['id', ['Awal Perjalanan', 'Adaptasi & Pengembangan', 'Pengembangan Layanan', 'Transformasi Digital', 'Terus Bertumbuh'], 'Ocean Tour & Travel berdiri pada tahun 2018'],
    'English' => ['en', ['The Journey Begins', 'Adapting & Evolving', 'Expanding Our Services', 'Digital Transformation', 'Continuing to Grow'], 'Ocean Tour & Travel was founded in 2018'],
]);
