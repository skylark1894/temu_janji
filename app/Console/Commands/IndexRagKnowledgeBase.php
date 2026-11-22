<?php

namespace App\Console\Commands;

use App\Services\RagService;
use Illuminate\Console\Command;

class IndexRagKnowledgeBase extends Command
{
    protected $signature = 'rag:index {--without-embeddings : Bangun indeks teks RAG tanpa memanggil Gemini Embedding API}';

    protected $description = 'Sinkronisasi dan bangkitkan vector embedding RAG dari data vendor aktif, paket layanan, kategori, ulasan, dan panduan Temu Janji';

    public function handle(RagService $rag): int
    {
        $withEmbeddings = !$this->option('without-embeddings');
        $this->info($withEmbeddings
            ? 'Memulai sinkronisasi RAG Knowledge Base + Gemini Embeddings...'
            : 'Memulai sinkronisasi indeks teks RAG (tanpa API embedding)...');

        $stats = $rag->syncKnowledgeBase($withEmbeddings);

        $this->line("Dokumen diproses    : {$stats['indexed']}");
        $this->line("Vector baru dibuat  : {$stats['embedded']}");
        $this->line("Cache tidak berubah : {$stats['skipped_cached']}");
        $this->line("Dinonaktifkan (BR03): {$stats['deactivated']}");
        $this->info("Total dokumen aktif : {$stats['total_active']}");

        return self::SUCCESS;
    }
}
