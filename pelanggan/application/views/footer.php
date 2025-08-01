<?php
// footer.php
?>
<style>
    /* Tambahkan semua CSS di sini */
    body {
        display: flex;
        flex-direction: column;
        min-height: 100vh;
        margin: 0;
        font-family: 'Glacial Indifference', Arial, sans-serif;
        background-color: #f4f4f4;
    }

    footer {
        background-color: #90323D; /* Warna footer sesuai dengan tema aplikasi */
        color: white;
        border-top: 3px solid #7A3E3A; /* Border yang lebih sesuai */
        padding: 25px 5%;
        margin-top: auto; /* Untuk memastikan footer di bawah */
        z-index: 100;
    }

    .footer-content {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        flex-wrap: wrap;
        max-width: 1200px;
        margin: 0 auto;
    }

    .footer-section {
        flex: 1;
        min-width: 280px;
        margin-bottom: 20px;
        padding: 0 15px;
    }

    .footer-section:first-child {
        margin-right: auto;
    }

    .footer-section:last-child {
        margin-left: 40px;
    }

    .footer-section h5 {
        font-weight: bold;
        margin-bottom: 15px;
        font-size: 1.1em;
        color: #FFFFFF;
        border-bottom: 2px solid #A85A56;
        padding-bottom: 5px;
        display: inline-block;
    }

    .footer-section p {
        margin: 8px 0;
        line-height: 1.6;
        color: #F0F0F0;
        font-size: 0.95em;
    }

    .footer-section i {
        margin-right: 10px;
        width: 20px;
        text-align: center;
    }

    .email {
        color: #FFB74D;
        font-weight: 500;
    }

    .whatsapp {
        color: #4CAF50;
        font-weight: 500;
    }

    .instagram {
        background: linear-gradient(45deg, #f09433 0%, #e6683c 25%, #dc2743 50%, #cc2366 75%, #bc1888 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        font-weight: bold;
    }

    /* Hover effects untuk interaktivitas */
    .footer-section p:hover {
        color: #FFFFFF;
        transition: color 0.3s ease;
    }

    /* Copyright section */
    .footer-bottom {
        text-align: center;
        margin-top: 20px;
        padding-top: 20px;
        border-top: 1px solid #A85A56;
        color: #D0D0D0;
        font-size: 0.9em;
    }

    @media (max-width: 768px) {
        footer {
            padding: 20px 3%;
        }
        
        .footer-content {
            flex-direction: column;
            align-items: flex-start;
            text-align: left;
        }

        .footer-section {
            min-width: 100%;
            margin-bottom: 25px;
            padding: 0 10px;
        }

        .footer-section:last-child {
            margin-left: 0;
        }

        .footer-section h5 {
            font-size: 1.05em;
        }
    }

    @media (max-width: 480px) {
        .footer-section {
            padding: 0 5px;
        }
        
        .footer-section p {
            font-size: 0.9em;
        }
    }
</style>

<footer>
    <div class="footer-content">
        <div class="footer-section">
            <h5>Tentang Kalakost</h5>
            <p>Sistem informasi pengelolaan kost yang memudahkan penghuni dan pemilik kost dalam mengelola data kamar, pembayaran, dan pelaporan.</p>
            <p><i class="fas fa-map-marker-alt"></i>Jl. Contoh No. 123, Yogyakarta</p>
        </div>
        
        <div class="footer-section">
            <h5>Hubungi Kami</h5>
            <p><i class="fas fa-envelope"></i><span class="email">info@kalakost.com</span></p>
            <p><i class="fab fa-whatsapp"></i><span class="whatsapp">+62 812-3456-7890</span></p>
            <p><i class="fab fa-instagram"></i><span class="instagram">@kalakost_official</span></p>
        </div>
    </div>
    
    <div class="footer-bottom">
        <p>&copy; <?php echo date('Y'); ?> Kalakost. Semua hak dilindungi undang-undang.</p>
    </div>
</footer>