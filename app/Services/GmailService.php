<?php

namespace App\Services;

use Google\Client;
use Google\Service\Gmail;
use Google\Service\Gmail\Message;
use Illuminate\Support\Facades\Log;

class GmailService
{
    private $client;
    private $service;

    public function __construct()
    {
        $this->client = new Client();
        $this->client->setClientId(env('GMAIL_CLIENT_ID'));
        $this->client->setClientSecret(env('GMAIL_CLIENT_SECRET'));
        
        // PERBAIKAN: Tambah semua scope yang dibutuhkan
        $this->client->addScope([
            Gmail::GMAIL_SEND,
            Gmail::GMAIL_READONLY,
            Gmail::GMAIL_COMPOSE,
            'https://www.googleapis.com/auth/userinfo.email',
            'https://www.googleapis.com/auth/userinfo.profile'
        ]);
        
        $this->client->setAccessType('offline');
        
        // PERBAIKAN: Set access token dan refresh token dengan benar
        $accessToken = [
            'access_token' => env('GMAIL_ACCESS_TOKEN'),
            'refresh_token' => env('GMAIL_REFRESH_TOKEN'),
            'token_type' => 'Bearer',
            'expires_in' => 3600,
            'created' => time()
        ];
        
        $this->client->setAccessToken($accessToken);
        
        // PERBAIKAN: Cek apakah token sudah expired dan refresh jika perlu
        if ($this->client->isAccessTokenExpired()) {
            Log::info('Access token expired, refreshing...');
            
            if ($refreshToken = $this->client->getRefreshToken()) {
                $this->client->fetchAccessTokenWithRefreshToken($refreshToken);
                $newAccessToken = $this->client->getAccessToken();
                Log::info('Token refreshed successfully', ['new_token' => substr($newAccessToken['access_token'], 0, 20) . '...']);
            } else {
                Log::error('No refresh token available');
                throw new \Exception('No refresh token available for Gmail API');
            }
        }
        
        $this->service = new Gmail($this->client);
    }

    /**
     * Kirim email tanggapan ke mahasiswa
     */
    public function sendTanggapanEmail($toEmail, $adminName, $adminEmail, $kodelaporan, $judulLaporan, $tanggapan, $status)
    {
        try {
            Log::info('Attempting to send email', [
                'to' => $toEmail,
                'from' => $adminEmail,
                'kode_laporan' => $kodelaporan
            ]);
            
            $subject = "Tanggapan Laporan #{$kodelaporan} - {$judulLaporan}";
            
            $htmlBody = $this->buildEmailTemplate($adminName, $kodelaporan, $judulLaporan, $tanggapan, $status);
            
            $rawMessage = $this->createRawMessage($adminEmail, $toEmail, $subject, $htmlBody, $adminName);
            
            $message = new Message();
            $message->setRaw($rawMessage);
            
            $result = $this->service->users_messages->send('me', $message);
            
            Log::info('Email berhasil dikirim', [
                'to' => $toEmail,
                'from' => $adminEmail,
                'subject' => $subject,
                'message_id' => $result->getId()
            ]);
            
            return true;
            
        } catch (\Google\Service\Exception $e) {
            Log::error('Gmail API Error: ' . $e->getMessage(), [
                'to' => $toEmail,
                'from' => $adminEmail,
                'error_code' => $e->getCode(),
                'error_details' => $e->getErrors()
            ]);
            
            return false;
            
        } catch (\Exception $e) {
            Log::error('Gagal kirim email: ' . $e->getMessage(), [
                'to' => $toEmail,
                'from' => $adminEmail,
                'error' => $e->getTraceAsString()
            ]);
            
            return false;
        }
    }

    /**
     * Buat template email HTML
     */
    private function buildEmailTemplate($adminName, $kodelaporan, $judulLaporan, $tanggapan, $status)
    {
        $statusBadge = $this->getStatusBadge($status);
        
        return "
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='utf-8'>
            <meta name='viewport' content='width=device-width, initial-scale=1'>
            <title>Tanggapan Laporan</title>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; margin: 0; padding: 20px; background-color: #f4f4f4; }
                .container { max-width: 600px; margin: 0 auto; background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 0 20px rgba(0,0,0,0.1); }
                .header { background: linear-gradient(135deg, #007bff, #0056b3); color: white; padding: 30px; text-align: center; }
                .header h1 { margin: 0; font-size: 24px; }
                .content { padding: 30px; }
                .info-box { background: #f8f9fa; padding: 20px; border-radius: 8px; margin: 15px 0; border-left: 4px solid #007bff; }
                .tanggapan-box { background: #e8f5e8; padding: 20px; border-radius: 8px; margin: 15px 0; border-left: 4px solid #28a745; }
                .status-badge { display: inline-block; padding: 8px 16px; border-radius: 20px; font-size: 12px; font-weight: bold; text-transform: uppercase; }
                .status-checking { background: #fff3cd; color: #856404; }
                .status-process { background: #d1ecf1; color: #0c5460; }
                .status-selesai { background: #d4edda; color: #155724; }
                .status-rejected { background: #f8d7da; color: #721c24; }
                .footer { background: #f8f9fa; padding: 20px; text-align: center; font-size: 12px; color: #666; }
                .btn { display: inline-block; padding: 12px 24px; background: #007bff; color: white; text-decoration: none; border-radius: 5px; margin: 10px 0; }
                .highlight { color: #007bff; font-weight: bold; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>📧 Tanggapan Laporan Anda</h1>
                    <p>Sistem Pengaduan Mahasiswa</p>
                </div>
                
                <div class='content'>
                    <p>Yth. Mahasiswa yang terhormat,</p>
                    
                    <p>Kami telah memberikan tanggapan untuk laporan Anda. Berikut adalah detailnya:</p>
                    
                    <div class='info-box'>
                        <h3>📋 Detail Laporan</h3>
                        <p><strong>Kode Laporan:</strong> <span class='highlight'>{$kodelaporan}</span></p>
                        <p><strong>Judul:</strong> {$judulLaporan}</p>
                        <p><strong>Status Saat Ini:</strong> {$statusBadge}</p>
                        <p><strong>Tanggal Tanggapan:</strong> " . date('d F Y, H:i') . " WIB</p>
                    </div>
                    
                    <div class='tanggapan-box'>
                        <h3>💬 Tanggapan Petugas</h3>
                        <p><strong>Dari:</strong> {$adminName}</p>
                        <div style='background: white; padding: 15px; border-radius: 5px; margin-top: 10px;'>
                            " . nl2br(htmlspecialchars($tanggapan)) . "
                        </div>
                    </div>
                    
                    <div style='background: #fff3cd; padding: 15px; border-radius: 8px; border-left: 4px solid #ffc107;'>
                        <p><strong>ℹ️ Informasi Penting:</strong></p>
                        <ul>
                            <li>Anda dapat memantau perkembangan laporan melalui sistem</li>
                            <li>Jika ada pertanyaan lebih lanjut, silakan hubungi bagian terkait</li>
                            <li>Email ini dikirim secara otomatis, mohon tidak membalas ke email ini</li>
                        </ul>
                    </div>
                </div>
                
                <div class='footer'>
                    <p>© " . date('Y') . " Sistem Pengaduan Mahasiswa</p>
                    <p>Email ini dikirim secara otomatis oleh sistem</p>
                </div>
            </div>
        </body>
        </html>";
    }

    /**
     * Get status badge HTML
     */
    private function getStatusBadge($status)
    {
        switch ($status) {
            case 'checking':
                return "<span class='status-badge status-checking'>⏳ Checking</span>";
            case 'process':
                return "<span class='status-badge status-process'>⚙️ Process</span>";
            case 'selesai':
                return "<span class='status-badge status-selesai'>✅ Selesai</span>";
            case 'rejected':
                return "<span class='status-badge status-rejected'>❌ Rejected</span>";
            default:
                return "<span class='status-badge status-checking'>❓ Unknown</span>";
        }
    }

    /**
     * Create raw email message
     */
    private function createRawMessage($from, $to, $subject, $htmlBody, $fromName = null)
    {
        $fromHeader = $fromName ? "{$fromName} <{$from}>" : $from;
        
        $headers = [
            'From' => $fromHeader,
            'To' => $to,
            'Subject' => '=?UTF-8?B?' . base64_encode($subject) . '?=',
            'MIME-Version' => '1.0',
            'Content-Type' => 'text/html; charset=UTF-8',
            'Content-Transfer-Encoding' => 'base64'
        ];

        $headerString = '';
        foreach ($headers as $key => $value) {
            $headerString .= "{$key}: {$value}\r\n";
        }

        $message = $headerString . "\r\n" . base64_encode($htmlBody);
        
        return base64_encode($message);
    }

    /**
     * Test koneksi Gmail API
     */
    public function testConnection()
    {
        try {
            Log::info('Testing Gmail API connection...');
            
            $profile = $this->service->users->getProfile('me');
            
            Log::info('Gmail API connection successful', [
                'email' => $profile->getEmailAddress(),
                'total_messages' => $profile->getMessagesTotal()
            ]);
            
            return [
                'success' => true,
                'email' => $profile->getEmailAddress(),
                'message' => 'Koneksi Gmail API berhasil'
            ];
            
        } catch (\Google\Service\Exception $e) {
            Log::error('Gmail API connection failed', [
                'error' => $e->getMessage(),
                'code' => $e->getCode(),
                'errors' => $e->getErrors()
            ]);
            
            return [
                'success' => false,
                'message' => 'Koneksi Gmail API gagal: ' . $e->getMessage()
            ];
            
        } catch (\Exception $e) {
            Log::error('Gmail API connection error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return [
                'success' => false,
                'message' => 'Koneksi Gmail API gagal: ' . $e->getMessage()
            ];
        }
    }
}