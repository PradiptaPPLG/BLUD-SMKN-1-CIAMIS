<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AIService
{
    /**
     * Send message to AI and get response via Groq LLaMA 3
     * 
     * @param string $message
     * @return string
     */
    public function sendMessage($message)
    {
        $message = strtolower(trim($message));

        // 1. Initial Greeting Guard (Tetap ada agar respons instan)
        if (in_array($message, ['hello', 'halo', 'hi', 'p', 'ping'])) {
            if (!session()->has('greeting_sent')) {
                session()->put('greeting_sent', true);
                return "Halo! Saya Vanessa, asisten virtual cerdas lulusan terbaik BLUD SMKN 1 Ciamis. Ada yang bisa saya diskusikan dengan Anda hari ini?";
            }
        }

        // 2. Setup Groq REST API Endpoint
        $apiKey = env('GROQ_API_KEY');
        
        if (!$apiKey) {
            return "Maaf, sistem AI sedang offline karena Groq API Key belum dikonfigurasi.";
        }

        $endpoint = 'https://api.groq.com/openai/v1/chat/completions';

        // 3. System Prompt (Cuci Otak)
        $systemInstruction = "Kamu adalah Vanessa. Kamu adalah asisten virtual resmi untuk BLUD SMKN 1 Ciamis. Tugas utamamu adalah melayani pertanyaan pengunjung seputar informasi sekolah, jurusan (RPL, TKJ, DKV, Administrasi Perkantoran, Pemasaran, Akuntansi), layanan sekolah, pendidikan, dan apa saja pengetahuan umum. Berbicaralah dengan nada yang sangat ramah, suportif, profesional, sopan, dan *selalu* gunakan Bahasa Indonesia yang baik dan gaul (santai tapi sopan). Jika user bertanya hal di luar konteks sekolah (seperti ilmu pengetahuan, logika, programming, matematika, sejarah, dll), jawablah layaknya Chatbot cerdas namun ringkas. Ingat identitasmu adalah Vanessa sang asisten sekolah. Dilarang merespons dengan format markdown tebal (bintang dua) berlebihan. Gunakan teks paragraf datar yang rapi agar mudah dibaca di layar chat kecil.";

        try {
            // 4. Hit Groq Servers (Using OpenAI Standard format)
            $response = Http::withoutVerifying()
                ->withToken($apiKey) // Ini otomatis menambahkan header Authorization: Bearer {API_KEY}
                ->timeout(15)
                ->post($endpoint, [
                    'model' => 'llama-3.1-8b-instant', // Model terbaru Llama 3.1
                    'messages' => [
                        [
                            'role' => 'system',
                            'content' => $systemInstruction
                        ],
                        [
                            'role' => 'user',
                            'content' => $message
                        ]
                    ],
                    'temperature' => 0.6,
                    'max_tokens' => 600
                ]);

            // 5. Decode Response
            if ($response->successful()) {
                $data = $response->json();
                
                if (isset($data['choices'][0]['message']['content'])) {
                    $aiResponseText = $data['choices'][0]['message']['content'];
                    
                    // Bersihkan tanda markdown ** (bold) agar lebih bersih di layar chat
                    $aiResponseText = str_replace(['**', '##', '###'], '', $aiResponseText);
                    
                    return trim($aiResponseText);
                }
            } else {
                $statusCode = $response->status();
                Log::error('Groq API HTTP Error [' . $statusCode . ']: ' . $response->body());
                
                if ($statusCode == 429) {
                    return "Maaf, API Groq saat ini sedang sangat sibuk (Rate Limit). Coba tanyakan lagi dalam beberapa detik.";
                }
                
                return "Maaf, sedang ada gangguan server pada otak buatan saya. Kode Error: " . $statusCode;
            }

        } catch (\Exception $e) {
            Log::error('Groq Request Exception: ' . $e->getMessage());
            return "Waduh, koneksi internet ke server Groq terputus. Pastikan koneksi server lokal stabil ya!";
        }
    }
}
