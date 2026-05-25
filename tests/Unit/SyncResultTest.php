<?php

namespace Tests\Unit;

use App\DataTransferObjects\SyncResult;
use Tests\TestCase;

class SyncResultTest extends TestCase
{
    public function test_success_creates_sync_result(): void
    {
        $result = SyncResult::success('sekolah', 1, 2, 3, 'Berhasil');

        $this->assertEquals('sekolah', $result->entity);
        $this->assertEquals('success', $result->status);
        $this->assertEquals(1, $result->inserted);
        $this->assertEquals(2, $result->updated);
        $this->assertEquals(3, $result->total);
        $this->assertEquals('Berhasil', $result->message);
    }

    public function test_partial_creates_sync_result(): void
    {
        $result = SyncResult::partial('siswa', 5, 3, 2, [['error' => 'Gagal']]);

        $this->assertEquals('siswa', $result->entity);
        $this->assertEquals('partial', $result->status);
        $this->assertEquals(5, $result->inserted);
        $this->assertEquals(3, $result->updated);
        $this->assertEquals(2, $result->failed);
        $this->assertEquals(10, $result->total);
        $this->assertCount(1, $result->errors);
    }

    public function test_error_creates_sync_result(): void
    {
        $result = SyncResult::error('pegawai', 'Gagal fetch API');

        $this->assertEquals('pegawai', $result->entity);
        $this->assertEquals('error', $result->status);
        $this->assertEquals(1, $result->failed);
        $this->assertEquals('Gagal fetch API', $result->message);
    }

    public function test_success_total_defaults_to_inserted_plus_updated(): void
    {
        $result = SyncResult::success('kelas', 3, 4);

        $this->assertEquals(7, $result->total);
    }
}
