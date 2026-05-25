<?php

namespace App\Notifications;

use App\DataTransferObjects\SyncResult;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class DapodikSyncComplete extends Notification
{
    use Queueable;

    public function __construct(
        public SyncResult $result,
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        $icon = match ($this->result->status) {
            'success' => 'check-circle',
            'partial' => 'exclamation-triangle',
            default => 'x-circle',
        };

        $title = match ($this->result->status) {
            'success' => 'Sinkronisasi Dapodik Berhasil',
            'partial' => 'Sinkronisasi Dapodik Sebagian',
            default => 'Sinkronisasi Dapodik Gagal',
        };

        return [
            'icon' => $icon,
            'title' => $title,
            'entity' => $this->result->entity,
            'message' => $this->result->message ?? '',
            'total' => $this->result->total,
            'inserted' => $this->result->inserted,
            'updated' => $this->result->updated,
            'failed' => $this->result->failed,
            'status' => $this->result->status,
            'url' => route('admin.dapodik.log'),
        ];
    }

    public function databaseType(object $notifiable): string
    {
        return 'dapodik-sync-'.$this->result->status;
    }
}
