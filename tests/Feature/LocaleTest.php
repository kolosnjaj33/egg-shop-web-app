<?php

namespace Tests\Feature;

use Tests\TestCase;

class LocaleTest extends TestCase
{
    public function test_the_language_choice_is_stored_for_the_next_request(): void
    {
        $this->from(route('home'))
            ->get(route('locale.switch', 'sr'))
            ->assertRedirect(route('home'));

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Od naših koka do vaše kuhinje.', false);
    }

    public function test_english_can_be_selected_again(): void
    {
        $this->from(route('home'))
            ->get(route('locale.switch', 'en'))
            ->assertRedirect(route('home'));

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Free-range eggs from hens that live outdoors.', false);
    }

    public function test_an_unknown_language_is_rejected(): void
    {
        $this->get('/locale/de')->assertNotFound();
    }
}
