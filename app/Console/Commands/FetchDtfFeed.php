<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use App\Models\FeedItem;

class FetchDtfFeed extends Command
{
    protected $signature = 'dtf:fetch-feed';
    protected $description = 'Получает новости из API DTF и сохраняет в БД';

    public function handle()
    {
        $this->info('Запрос к DTF API...');

        $response = Http::get('https://api.dtf.ru/v2.10/feed');

        if ($response->failed()) {
            $this->error('Ошибка API: ' . $response->status());
            return 1;
        }

        $data = $response->json();
        $items = $data['result']['items'] ?? [];

        $count = 0;
        foreach ($items as $item) {
            // нас интересуют только элементы типа "news"
            if (($item['type'] ?? '') !== 'news') {
                continue;
            }

            foreach ($item['data']['news'] as $new) {
                FeedItem::updateOrCreate(
                    [
                        'custom_uri'   => $new['customUri'],
                        'title'        => $new['title'],
                        'published_at' => $new['date'],
                    ]
                );
                $count++;
            }
        }

        $this->info("Сохранено/обновлено {$count} записей.");
        return 0;
    }
}
