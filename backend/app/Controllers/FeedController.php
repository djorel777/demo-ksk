<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Response;
use App\Models\AnnouncementModel;

final class FeedController extends BaseController
{
    public function index(): array
    {
        $feed = new AnnouncementModel($this->config);
        return Response::json([
            'items' => $feed->latest(50, $this->lang),
        ]);
    }
}
