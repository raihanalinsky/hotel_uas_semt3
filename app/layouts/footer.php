<!-- Footer Text -->

<head>
    <style>
        * {
            box-sizing: border-box;
        }

        html,
        body {
            margin: 0;
            padding: 0;
            min-height: 100vh;
        }

        .layout-container {
            display: flex;
            min-height: 100vh;
        }

        .main-wrapper {
            flex: 1;
            /* mengisi sisa lebar di sebelah sidebar */
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .content {
            flex: 1 0 auto;
            /* mendorong footer ke bawah saat konten pendek */
            padding: 24px;
        }

        .app-footer {
            margin-top: auto;
            padding: 16px 24px;
            text-align: center;
            background-color: #f8fafc;
        }

        .app-footer p {
            margin: 0;
            /* menghilangkan jarak kosong bawaan tag <p> */
        }
    </style>
</head>

<footer class="footer text-center">
    All Rights Reserved by Mercure Hotel Tangerang Centre.
</footer>
<!-- All Required Jquery & Template JS -->
<script src="assets/libs/jquery/dist/jquery.min.js"></script>
<script src="assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/libs/perfect-scrollbar/dist/perfect-scrollbar.jquery.min.js"></script>
<script src="assets/extra-libs/sparkline/sparkline.js"></script>

<!-- Wave Effects -->
<script src="dist/js/waves.js"></script>
<!-- Menu Sidebar (Penggerak Hamburger) -->
<script src="dist/js/sidebarmenu.js"></script>
<!-- Custom JavaScript -->
<script src="dist/js/custom.min.js"></script>
</body>

</html>