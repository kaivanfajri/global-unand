<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Configuration>
 */
class ConfigurationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            "pinned_news_id" => 1,
            "view_telp" => "(0751) 71181",
            "view_website" => "www.unand.ac.id",
            "view_alamat" => "Limau Manis, Pauh, Padang City, West Sumatra 25175",
            "url_telp" => "tel:075171181",
            "url_website" => "https://www.unand.ac.id/",
            "url_alamat" => "https://www.google.com/maps/dir//unand/data=!4m6!4m5!1m1!4e2!1m2!1m1!1s0x2fd4b7969c6d51df:0xe826014ce459af90?sa=X&ved=2ahUKEwigr_6CoPKBAxUccWwGHYM8DG4Q9Rd6BAg6EAA&ved=2ahUKEwigr_6CoPKBAxUccWwGHYM8DG4Q9Rd6BAhIEAQ",
            "url_facebook" => "https://www.facebook.com/unandofficial",
            "url_instagram" => "https://www.instagram.com/unandofficial",
            "url_twitter" => "https://twitter.com/UnandOfficial",
            "url_whatsapp" => "https://api.whatsapp.com/send/?phone=6275171181",
            "embed_map" => "https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d13418.394932552124!2d100.45418058052037!3d-0.9121912515376848!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2fd4b7969c6d51df%3A0xe826014ce459af90!2sAndalas%20University!5e0!3m2!1sen!2sid!4v1696478860898!5m2!1sen!2sid"
        ];
    }
}
