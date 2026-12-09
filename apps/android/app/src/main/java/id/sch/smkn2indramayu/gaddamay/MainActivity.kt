package id.sch.smkn2indramayu.gaddamay

import android.Manifest
import android.annotation.SuppressLint
import android.app.DownloadManager
import android.content.ContentValues
import android.content.Context
import android.content.Intent
import android.content.pm.PackageManager
import android.graphics.Bitmap
import android.graphics.Color
import android.net.Uri
import android.os.Build
import android.os.Bundle
import android.os.Environment
import android.provider.MediaStore
import android.util.Base64
import android.view.View
import android.view.WindowManager
import android.webkit.CookieManager
import android.webkit.GeolocationPermissions
import android.webkit.JavascriptInterface
import android.webkit.PermissionRequest
import android.webkit.URLUtil
import android.webkit.ValueCallback
import android.webkit.WebChromeClient
import android.webkit.WebResourceError
import android.webkit.WebResourceRequest
import android.webkit.WebSettings
import android.webkit.WebView
import android.webkit.WebViewClient
import android.widget.Button
import android.widget.EditText
import android.widget.Toast
import androidx.activity.OnBackPressedCallback
import androidx.activity.result.contract.ActivityResultContracts
import androidx.appcompat.app.AlertDialog
import androidx.appcompat.app.AppCompatActivity
import androidx.core.content.ContextCompat
import androidx.core.content.FileProvider
import androidx.core.view.WindowCompat
import androidx.core.view.WindowInsetsCompat
import androidx.core.view.WindowInsetsControllerCompat
import androidx.recyclerview.widget.GridLayoutManager
import id.sch.smkn2indramayu.gaddamay.databinding.ActivityMainBinding
import java.io.File
import java.io.FileOutputStream

class MainActivity : AppCompatActivity() {

    private lateinit var binding: ActivityMainBinding
    private lateinit var configManager: ServerConfigManager

    private var filePathCallback: ValueCallback<Array<Uri>>? = null
    private var cameraPhotoUri: Uri? = null
    private var pendingWebPermissionRequest: PermissionRequest? = null
    private var pendingGeoCallback: GeolocationPermissions.Callback? = null
    private var pendingGeoOrigin: String? = null

    private var currentLoadedUrl: String = ""
    private var isExamModeActive: Boolean = false
    private var isShowingMenuHub: Boolean = true

    private val requestMultiplePermissions =
        registerForActivityResult(ActivityResultContracts.RequestMultiplePermissions()) { results ->
            val denied = results.filterValues { !it }.keys
            if (denied.isEmpty()) {
                Toast.makeText(this, "Semua izin sensitif aktif & siap digunakan!", Toast.LENGTH_SHORT).show()
            } else {
                Toast.makeText(
                    this,
                    "Sebagian izin belum diberikan (${denied.size}). Beberapa fitur kamera/GPS mungkin terbatas.",
                    Toast.LENGTH_LONG
                ).show()
            }

            pendingWebPermissionRequest?.let { req ->
                req.grant(req.resources)
                pendingWebPermissionRequest = null
            }

            pendingGeoCallback?.let { cb ->
                cb.invoke(pendingGeoOrigin, true, false)
                pendingGeoCallback = null
                pendingGeoOrigin = null
            }
        }

    private val fileChooserLauncher =
        registerForActivityResult(ActivityResultContracts.StartActivityForResult()) { result ->
            val callback = filePathCallback
            filePathCallback = null
            if (callback == null) return@registerForActivityResult

            if (result.resultCode == RESULT_OK) {
                val dataUri = result.data?.data
                val clipData = result.data?.clipData
                val uris = when {
                    clipData != null && clipData.itemCount > 0 -> {
                        Array(clipData.itemCount) { i -> clipData.getItemAt(i).uri }
                    }
                    dataUri != null -> arrayOf(dataUri)
                    cameraPhotoUri != null -> arrayOf(cameraPhotoUri!!)
                    else -> null
                }
                callback.onReceiveValue(uris)
            } else {
                callback.onReceiveValue(null)
            }
            cameraPhotoUri = null
        }

    override fun onCreate(savedInstanceState: Bundle?) {
        super.onCreate(savedInstanceState)
        binding = ActivityMainBinding.inflate(layoutInflater)
        setContentView(binding.root)

        configManager = ServerConfigManager(this)

        setupMenuHub()
        setupWebView()
        setupBottomNavigation()
        setupToolbarActions()
        setupBackNavigation()
        updateServerBadge()

        // Minta izin sensitif saat pertama kali dibuka agar kamera/GPS/notifikasi tidak terhalang browser
        requestSensitivePermissionsIfNeeded(showAlreadyGrantedToast = false)
    }

    private fun setupMenuHub() {
        val apps = listOf(
            AppModule(
                id = "portal",
                title = "Portal Utama",
                description = "Beranda satu pintu seluruh modul SMKN 2 Indramayu.",
                badge = "PORTAL",
                path = "/",
                iconRes = R.drawable.ic_school,
                iconBgColor = Color.parseColor("#00117C"),
                badgeBgColor = Color.parseColor("#DBEAFE"),
                badgeTextColor = Color.parseColor("#1E3A8A")
            ),
            AppModule(
                id = "cbt",
                title = "CBT Exam Browser",
                description = "Ujian sekolah terkunci anti-screenshot & anti-cheat.",
                badge = "EXAM LOCK",
                path = "/cbt/login",
                isExamMode = true,
                iconRes = R.drawable.ic_exam,
                iconBgColor = Color.parseColor("#DC2626"),
                badgeBgColor = Color.parseColor("#FEE2E2"),
                badgeTextColor = Color.parseColor("#991B1B")
            ),
            AppModule(
                id = "agenda",
                title = "Agenda & Jurnal KBM",
                description = "Login Guru, Waka, Piket & Ketua Kelas untuk jurnal KBM.",
                badge = "AKADEMIK",
                path = "/login",
                iconRes = R.drawable.ic_grid,
                iconBgColor = Color.parseColor("#1A56DB"),
                badgeBgColor = Color.parseColor("#E0E7FF"),
                badgeTextColor = Color.parseColor("#1E40AF")
            ),
            AppModule(
                id = "gate",
                title = "Presensi Gerbang",
                description = "Aplikasi Gerbang RFID / Barcode & Notifikasi WA (Port 8080).",
                badge = "GATE CI4",
                path = "/",
                isGateServer = true,
                iconRes = R.drawable.ic_shield,
                iconBgColor = Color.parseColor("#059669"),
                badgeBgColor = Color.parseColor("#D1FAE5"),
                badgeTextColor = Color.parseColor("#065F46")
            ),
            AppModule(
                id = "lms",
                title = "LMS, TKA & Tes Fisik",
                description = "Materi diferensiasi, simulasi TKA & kebugaran PJOK.",
                badge = "LMS",
                path = "/lms/my-learning",
                iconRes = R.drawable.ic_school,
                iconBgColor = Color.parseColor("#0891B2"),
                badgeBgColor = Color.parseColor("#CFFAFE"),
                badgeTextColor = Color.parseColor("#155E75")
            ),
            AppModule(
                id = "perpus",
                title = "Perpus Digital",
                description = "Baca e-book PDF interaktif dengan lipatan halaman 3D.",
                badge = "E-BOOK",
                path = "/perpus/katalog",
                iconRes = R.drawable.ic_school,
                iconBgColor = Color.parseColor("#0D9488"),
                badgeBgColor = Color.parseColor("#CCFBF1"),
                badgeTextColor = Color.parseColor("#115E59")
            ),
            AppModule(
                id = "damai",
                title = "DamAI Chatbot",
                description = "Asisten AI edukatif privat khusus siswa & guru sekolah.",
                badge = "AI CHAT",
                path = "/tanya-ai",
                iconRes = R.drawable.ic_grid,
                iconBgColor = Color.parseColor("#4F46E5"),
                badgeBgColor = Color.parseColor("#E0E7FF"),
                badgeTextColor = Color.parseColor("#3730A3")
            ),
            AppModule(
                id = "ekskul",
                title = "Ekskul & Scan QR",
                description = "Presensi ekskul via kamera QR Kartu Pelajar & manual.",
                badge = "KAMERA QR",
                path = "/ekskul/presensi",
                iconRes = R.drawable.ic_qr,
                iconBgColor = Color.parseColor("#D97706"),
                badgeBgColor = Color.parseColor("#FEF3C7"),
                badgeTextColor = Color.parseColor("#92400E")
            ),
            AppModule(
                id = "kartu",
                title = "Kartu Digital & Profil",
                description = "Profil Hexagonal 6 Pilar & Kartu 2 Muka QR NIS/NIP.",
                badge = "ID CARD",
                path = "/profil/kartu",
                iconRes = R.drawable.ic_qr,
                iconBgColor = Color.parseColor("#0284C7"),
                badgeBgColor = Color.parseColor("#E0F2FE"),
                badgeTextColor = Color.parseColor("#075985")
            ),
            AppModule(
                id = "perduptar",
                title = "PERDUPTAR & Izin",
                description = "Buku saku poin taruna 2026 & pengajuan izin terpadu.",
                badge = "DISIPLIN",
                path = "/perduptar/poin",
                iconRes = R.drawable.ic_shield,
                iconBgColor = Color.parseColor("#B45309"),
                badgeBgColor = Color.parseColor("#FEF3C7"),
                badgeTextColor = Color.parseColor("#78350F")
            ),
            AppModule(
                id = "pkl",
                title = "PKL Geolocation",
                description = "Presensi GPS radius DUDI, swafoto & jurnal PKL.",
                badge = "GPS + CAM",
                path = "/pkl/presensi",
                iconRes = R.drawable.ic_school,
                iconBgColor = Color.parseColor("#2563EB"),
                badgeBgColor = Color.parseColor("#DBEAFE"),
                badgeTextColor = Color.parseColor("#1E40AF")
            ),
            AppModule(
                id = "parenting",
                title = "Portal Parenting",
                description = "Monitoring kehadiran & kedisiplinan siswa untuk orang tua.",
                badge = "ORTU",
                path = "/parenting",
                iconRes = R.drawable.ic_shield,
                iconBgColor = Color.parseColor("#BE123C"),
                badgeBgColor = Color.parseColor("#FFE4E6"),
                badgeTextColor = Color.parseColor("#9F1239")
            )
        )

        binding.recyclerApps.layoutManager = GridLayoutManager(this, 2)
        binding.recyclerApps.adapter = AppMenuAdapter(apps) { module ->
            openModule(module)
        }

        binding.btnGrantPermissions.setOnClickListener {
            requestSensitivePermissionsIfNeeded(showAlreadyGrantedToast = true)
        }

        binding.btnConfigServer.setOnClickListener {
            showServerSettingsDialog()
        }
    }

    @SuppressLint("SetJavaScriptEnabled")
    private fun setupWebView() {
        val ws = binding.webView.settings
        ws.javaScriptEnabled = true
        ws.domStorageEnabled = true
        ws.databaseEnabled = true
        ws.allowFileAccess = true
        ws.allowContentAccess = true
        ws.mediaPlaybackRequiresUserGesture = false
        ws.setGeolocationEnabled(true)
        ws.mixedContentMode = WebSettings.MIXED_CONTENT_ALWAYS_ALLOW
        ws.cacheMode = WebSettings.LOAD_DEFAULT
        // Sertakan User-Agent Exambro & GaddamayAndroid agar dikenali oleh CheckExambroMiddleware
        ws.userAgentString = "${ws.userAgentString} ExambroSMKN2-SecureApp GaddamayAndroid/2.0"

        CookieManager.getInstance().setAcceptCookie(true)
        CookieManager.getInstance().setAcceptThirdPartyCookies(binding.webView, true)

        binding.webView.addJavascriptInterface(WebAppBridge(), "GaddamayAndroid")

        binding.webView.webViewClient = object : WebViewClient() {
            override fun shouldOverrideUrlLoading(view: WebView?, request: WebResourceRequest?): Boolean {
                val url = request?.url?.toString() ?: return false
                if (url.startsWith("https://wa.me/") || url.startsWith("whatsapp://") || url.startsWith("tel:") || url.startsWith("mailto:")) {
                    if (isExamModeActive) {
                        Toast.makeText(this@MainActivity, "Tautan eksternal diblokir saat Mode Ujian CBT!", Toast.LENGTH_SHORT).show()
                        return true
                    }
                    try {
                        startActivity(Intent(Intent.ACTION_VIEW, Uri.parse(url)))
                    } catch (_: Exception) {
                    }
                    return true
                }
                return false
            }

            override fun onPageStarted(view: WebView?, url: String?, favicon: Bitmap?) {
                super.onPageStarted(view, url, favicon)
                binding.offlineContainer.visibility = View.GONE
                binding.progressBar.visibility = View.VISIBLE
                if (url != null) {
                    currentLoadedUrl = url
                    evaluateExamModeByUrl(url)
                }
            }

            override fun onPageFinished(view: WebView?, url: String?) {
                super.onPageFinished(view, url)
                binding.progressBar.visibility = View.GONE
                binding.swipeRefresh.isRefreshing = false
                if (url != null) {
                    currentLoadedUrl = url
                    evaluateExamModeByUrl(url)
                }
                injectBlobDownloadInterceptor()
            }

            override fun onReceivedError(view: WebView?, request: WebResourceRequest?, error: WebResourceError?) {
                super.onReceivedError(view, request, error)
                if (request?.isForMainFrame == true) {
                    binding.progressBar.visibility = View.GONE
                    binding.swipeRefresh.isRefreshing = false
                    binding.tvOfflineUrl.text = "Gagal terhubung ke:\n$currentLoadedUrl\n\nPastikan server aktif & HP berada di jaringan yang sama."
                    binding.offlineContainer.visibility = View.VISIBLE
                }
            }
        }

        binding.webView.webChromeClient = object : WebChromeClient() {
            override fun onProgressChanged(view: WebView?, newProgress: Int) {
                binding.progressBar.progress = newProgress
                if (newProgress >= 100) {
                    binding.progressBar.visibility = View.GONE
                }
            }

            override fun onPermissionRequest(request: PermissionRequest?) {
                if (request == null) return
                runOnUiThread {
                    val needed = mutableListOf<String>()
                    if (request.resources.contains(PermissionRequest.RESOURCE_VIDEO_CAPTURE) && !hasPermission(Manifest.permission.CAMERA)) {
                        needed.add(Manifest.permission.CAMERA)
                    }
                    if (request.resources.contains(PermissionRequest.RESOURCE_AUDIO_CAPTURE) && !hasPermission(Manifest.permission.RECORD_AUDIO)) {
                        needed.add(Manifest.permission.RECORD_AUDIO)
                    }

                    if (needed.isEmpty()) {
                        request.grant(request.resources)
                    } else {
                        pendingWebPermissionRequest = request
                        requestMultiplePermissions.launch(needed.toTypedArray())
                    }
                }
            }

            override fun onGeolocationPermissionsShowPrompt(origin: String?, callback: GeolocationPermissions.Callback?) {
                if (hasPermission(Manifest.permission.ACCESS_FINE_LOCATION) || hasPermission(Manifest.permission.ACCESS_COARSE_LOCATION)) {
                    callback?.invoke(origin, true, false)
                } else {
                    pendingGeoOrigin = origin
                    pendingGeoCallback = callback
                    requestMultiplePermissions.launch(
                        arrayOf(Manifest.permission.ACCESS_FINE_LOCATION, Manifest.permission.ACCESS_COARSE_LOCATION)
                    )
                }
            }

            override fun onShowFileChooser(
                webView: WebView?,
                filePathCallback: ValueCallback<Array<Uri>>?,
                fileChooserParams: FileChooserParams?
            ): Boolean {
                this@MainActivity.filePathCallback?.onReceiveValue(null)
                this@MainActivity.filePathCallback = filePathCallback

                val acceptTypes = fileChooserParams?.acceptTypes?.joinToString(",") ?: "*/*"
                val takePictureIntent = if (hasPermission(Manifest.permission.CAMERA) && (acceptTypes.contains("image") || acceptTypes == "*/*")) {
                    Intent(MediaStore.ACTION_IMAGE_CAPTURE).also { intent ->
                        val photoFile = File.createTempFile("GADDAMAY_", ".jpg", cacheDir)
                        cameraPhotoUri = FileProvider.getUriForFile(
                            this@MainActivity,
                            "${packageName}.fileprovider",
                            photoFile
                        )
                        intent.putExtra(MediaStore.EXTRA_OUTPUT, cameraPhotoUri)
                    }
                } else {
                    null
                }

                val contentIntent = Intent(Intent.ACTION_GET_CONTENT).apply {
                    addCategory(Intent.CATEGORY_OPENABLE)
                    type = if (acceptTypes.isNotBlank() && !acceptTypes.contains(",")) acceptTypes else "*/*"
                }

                val chooser = Intent(Intent.ACTION_CHOOSER).apply {
                    putExtra(Intent.EXTRA_INTENT, contentIntent)
                    putExtra(Intent.EXTRA_TITLE, "Pilih File atau Kamera")
                    if (takePictureIntent != null) {
                        putExtra(Intent.EXTRA_INITIAL_INTENTS, arrayOf(takePictureIntent))
                    }
                }

                fileChooserLauncher.launch(chooser)
                return true
            }
        }

        binding.webView.setDownloadListener { url, userAgent, contentDisposition, mimeType, _ ->
            if (url.startsWith("data:") || url.startsWith("blob:")) {
                Toast.makeText(this, "Memproses unduhan lokal...", Toast.LENGTH_SHORT).show()
                return@setDownloadListener
            }

            try {
                val filename = URLUtil.guessFileName(url, contentDisposition, mimeType)
                val request = DownloadManager.Request(Uri.parse(url)).apply {
                    setMimeType(mimeType)
                    addRequestHeader("cookie", CookieManager.getInstance().getCookie(url))
                    addRequestHeader("User-Agent", userAgent)
                    setTitle(filename)
                    setDescription("Mengunduh berkas GADDAMAY...")
                    setNotificationVisibility(DownloadManager.Request.VISIBILITY_VISIBLE_NOTIFY_COMPLETED)
                    setDestinationInExternalPublicDir(Environment.DIRECTORY_DOWNLOADS, filename)
                }
                val dm = getSystemService(Context.DOWNLOAD_SERVICE) as DownloadManager
                dm.enqueue(request)
                Toast.makeText(this, "Mengunduh $filename ke folder Downloads...", Toast.LENGTH_SHORT).show()
            } catch (e: Exception) {
                Toast.makeText(this, "Gagal mengunduh: ${e.message}", Toast.LENGTH_SHORT).show()
            }
        }

        binding.swipeRefresh.setOnRefreshListener {
            if (!isExamModeActive) {
                binding.webView.reload()
            } else {
                binding.swipeRefresh.isRefreshing = false
            }
        }

        binding.btnRetryLoad.setOnClickListener {
            binding.offlineContainer.visibility = View.GONE
            if (currentLoadedUrl.isNotEmpty()) {
                binding.webView.loadUrl(currentLoadedUrl)
            }
        }

        binding.btnOfflineSettings.setOnClickListener { showServerSettingsDialog() }
        binding.btnOfflineBackMenu.setOnClickListener { showMenuHub() }
    }

    private fun setupBottomNavigation() {
        binding.bottomNav.setOnItemSelectedListener { item ->
            when (item.itemId) {
                R.id.nav_menu -> {
                    showMenuHub()
                    true
                }
                R.id.nav_portal -> {
                    loadWebPath("/", isExam = false, title = "Portal & Agenda KBM")
                    true
                }
                R.id.nav_cbt -> {
                    loadWebPath("/cbt/login", isExam = true, title = "CBT Exam Browser")
                    true
                }
                R.id.nav_kartu -> {
                    loadWebPath("/profil/kartu", isExam = false, title = "Kartu Digital QR")
                    true
                }
                else -> false
            }
        }
    }

    private fun setupToolbarActions() {
        binding.btnRefresh.setOnClickListener {
            if (isShowingMenuHub) {
                updateServerBadge()
                Toast.makeText(this, "Menu aplikasi diperbarui", Toast.LENGTH_SHORT).show()
            } else if (!isExamModeActive) {
                binding.webView.reload()
            } else {
                Toast.makeText(this, "Refresh dinonaktifkan selama ujian berlangsung.", Toast.LENGTH_SHORT).show()
            }
        }

        binding.btnSettings.setOnClickListener {
            if (isExamModeActive) {
                Toast.makeText(this, "Pengaturan terkunci saat Mode Ujian CBT!", Toast.LENGTH_SHORT).show()
            } else {
                showServerSettingsDialog()
            }
        }
    }

    private fun setupBackNavigation() {
        onBackPressedDispatcher.addCallback(this, object : OnBackPressedCallback(true) {
            override fun handleOnBackPressed() {
                if (isExamModeActive && currentLoadedUrl.contains("/cbt/ujian/kerjakan")) {
                    AlertDialog.Builder(this@MainActivity)
                        .setTitle("Mode Exam Browser Aktif")
                        .setMessage("Anda sedang mengerjakan ujian CBT. Selesaikan ujian terlebih dahulu atau keluar dari sesi CBT?")
                        .setPositiveButton("Lanjut Ujian", null)
                        .setNegativeButton("Keluar ke Menu") { _, _ ->
                            setExamSecurityLock(false)
                            showMenuHub()
                        }
                        .show()
                    return
                }

                if (!isShowingMenuHub && binding.webView.canGoBack()) {
                    binding.webView.goBack()
                } else if (!isShowingMenuHub) {
                    showMenuHub()
                } else {
                    finish()
                }
            }
        })
    }

    private fun openModule(module: AppModule) {
        val base = if (module.isGateServer) configManager.getGateServerUrl() else configManager.getMainServerUrl()
        val targetUrl = "$base${module.path}"
        openUrlInWebView(targetUrl, module.title, module.isExamMode)
    }

    private fun loadWebPath(path: String, isExam: Boolean, title: String) {
        val base = configManager.getMainServerUrl()
        openUrlInWebView("$base$path", title, isExam)
    }

    private fun openUrlInWebView(url: String, title: String, enableExamHint: Boolean) {
        isShowingMenuHub = false
        binding.menuHubContainer.visibility = View.GONE
        binding.webContainer.visibility = View.VISIBLE
        binding.offlineContainer.visibility = View.GONE
        binding.tvHeaderTitle.text = title
        binding.tvHeaderSubtitle.text = url
        currentLoadedUrl = url

        if (enableExamHint) {
            evaluateExamModeByUrl(url)
        } else {
            setExamSecurityLock(false)
        }

        binding.webView.loadUrl(url)
    }

    private fun showMenuHub() {
        setExamSecurityLock(false)
        isShowingMenuHub = true
        binding.webContainer.visibility = View.GONE
        binding.menuHubContainer.visibility = View.VISIBLE
        binding.tvHeaderTitle.text = "GADDAMAY"
        binding.tvHeaderSubtitle.text = "Super-App SMKN 2 Indramayu"
        binding.bottomNav.menu.findItem(R.id.nav_menu)?.isChecked = true
    }

    private fun evaluateExamModeByUrl(url: String) {
        val inActiveExamRunner = url.contains("/cbt/ujian/kerjakan")
        val inCbtArea = url.contains("/cbt/ujian") || url.contains("/cbt/login")
        setExamSecurityLock(inActiveExamRunner || inCbtArea, strictFullscreen = inActiveExamRunner)
    }

    private fun setExamSecurityLock(locked: Boolean, strictFullscreen: Boolean = false) {
        isExamModeActive = locked
        binding.swipeRefresh.isEnabled = !locked

        if (locked) {
            window.addFlags(WindowManager.LayoutParams.FLAG_SECURE)
            window.addFlags(WindowManager.LayoutParams.FLAG_KEEP_SCREEN_ON)
            binding.tvHeaderSubtitle.text = "MODE EXAM BROWSER AMAN (ANTI-SCREENSHOT)"
        } else {
            window.clearFlags(WindowManager.LayoutParams.FLAG_SECURE)
            window.clearFlags(WindowManager.LayoutParams.FLAG_KEEP_SCREEN_ON)
        }

        if (strictFullscreen) {
            binding.topBar.visibility = View.GONE
            binding.bottomNav.visibility = View.GONE
            WindowCompat.setDecorFitsSystemWindows(window, false)
            WindowInsetsControllerCompat(window, binding.root).apply {
                hide(WindowInsetsCompat.Type.systemBars())
                systemBarsBehavior = WindowInsetsControllerCompat.BEHAVIOR_SHOW_TRANSIENT_BARS_BY_SWIPE
            }
        } else {
            binding.topBar.visibility = View.VISIBLE
            binding.bottomNav.visibility = View.VISIBLE
            WindowCompat.setDecorFitsSystemWindows(window, true)
            WindowInsetsControllerCompat(window, binding.root).show(WindowInsetsCompat.Type.systemBars())
        }
    }

    private fun injectBlobDownloadInterceptor() {
        val js = """
            (function() {
                if (window.__gaddamayBlobHooked) return;
                window.__gaddamayBlobHooked = true;
                document.addEventListener('click', function(e) {
                    var a = e.target.closest('a');
                    if (a && a.href && a.href.startsWith('data:image/')) {
                        e.preventDefault();
                        var name = a.getAttribute('download') || ('kartu-gaddamay-' + Date.now() + '.png');
                        if (window.GaddamayAndroid) {
                            window.GaddamayAndroid.saveBase64File(a.href, name, 'image/png');
                        }
                    }
                }, true);
            })();
        """.trimIndent()
        binding.webView.evaluateJavascript(js, null)
    }

    private fun showServerSettingsDialog() {
        val dialogView = layoutInflater.inflate(R.layout.dialog_server_settings, null)
        val etMain = dialogView.findViewById<EditText>(R.id.etMainServerUrl)
        val etGate = dialogView.findViewById<EditText>(R.id.etGateServerUrl)
        val btnEmulator = dialogView.findViewById<Button>(R.id.btnPresetEmulator)
        val btnLocal = dialogView.findViewById<Button>(R.id.btnPresetLocalhost)

        etMain.setText(configManager.getMainServerUrl())
        etGate.setText(configManager.getGateServerUrl())

        btnEmulator.setOnClickListener {
            etMain.setText("http://10.0.2.2:8000")
            etGate.setText("http://10.0.2.2:8080")
        }
        btnLocal.setOnClickListener {
            etMain.setText("http://127.0.0.1:8000")
            etGate.setText("http://127.0.0.1:8080")
        }

        AlertDialog.Builder(this)
            .setTitle("Konfigurasi Server GADDAMAY")
            .setView(dialogView)
            .setPositiveButton("Simpan") { _, _ ->
                configManager.saveServers(etMain.text.toString(), etGate.text.toString())
                updateServerBadge()
                Toast.makeText(this, "Alamat server diperbarui!", Toast.LENGTH_SHORT).show()
            }
            .setNegativeButton("Batal", null)
            .show()
    }

    private fun updateServerBadge() {
        binding.tvServerStatusBadge.text = "Server: ${configManager.getMainServerUrl()}"
    }

    private fun hasPermission(permission: String): Boolean {
        return ContextCompat.checkSelfPermission(this, permission) == PackageManager.PERMISSION_GRANTED
    }

    private fun requestSensitivePermissionsIfNeeded(showAlreadyGrantedToast: Boolean) {
        val perms = mutableListOf(
            Manifest.permission.CAMERA,
            Manifest.permission.ACCESS_FINE_LOCATION,
            Manifest.permission.ACCESS_COARSE_LOCATION,
            Manifest.permission.RECORD_AUDIO
        )

        if (Build.VERSION.SDK_INT >= Build.VERSION_CODES.TIRAMISU) {
            perms.add(Manifest.permission.POST_NOTIFICATIONS)
            perms.add(Manifest.permission.READ_MEDIA_IMAGES)
        } else {
            perms.add(Manifest.permission.READ_EXTERNAL_STORAGE)
            if (Build.VERSION.SDK_INT <= Build.VERSION_CODES.P) {
                perms.add(Manifest.permission.WRITE_EXTERNAL_STORAGE)
            }
        }

        val missing = perms.filter { !hasPermission(it) }
        if (missing.isNotEmpty()) {
            requestMultiplePermissions.launch(missing.toTypedArray())
        } else if (showAlreadyGrantedToast) {
            Toast.makeText(this, "Seluruh izin sensitif (Kamera, GPS, Notifikasi, File) sudah aktif.", Toast.LENGTH_SHORT).show()
        }
    }

    inner class WebAppBridge {
        @JavascriptInterface
        fun isNativeApp(): Boolean = true

        @JavascriptInterface
        fun getAppVersion(): String = BuildConfig.VERSION_NAME

        @JavascriptInterface
        fun enterExamMode() {
            runOnUiThread { setExamSecurityLock(true, strictFullscreen = true) }
        }

        @JavascriptInterface
        fun exitExamMode() {
            runOnUiThread { setExamSecurityLock(false, strictFullscreen = false) }
        }

        @JavascriptInterface
        fun requestAllPermissions() {
            runOnUiThread { requestSensitivePermissionsIfNeeded(showAlreadyGrantedToast = true) }
        }

        @JavascriptInterface
        fun saveBase64File(dataUri: String, filename: String, mimeType: String) {
            try {
                val base64Part = if (dataUri.contains(",")) dataUri.substringAfter(",") else dataUri
                val bytes = Base64.decode(base64Part, Base64.DEFAULT)

                if (Build.VERSION.SDK_INT >= Build.VERSION_CODES.Q) {
                    val values = ContentValues().apply {
                        put(MediaStore.Downloads.DISPLAY_NAME, filename)
                        put(MediaStore.Downloads.MIME_TYPE, mimeType)
                        put(MediaStore.Downloads.RELATIVE_PATH, Environment.DIRECTORY_DOWNLOADS + "/GADDAMAY")
                    }
                    val uri = contentResolver.insert(MediaStore.Downloads.EXTERNAL_CONTENT_URI, values)
                    uri?.let {
                        contentResolver.openOutputStream(it)?.use { out -> out.write(bytes) }
                    }
                } else {
                    val dir = File(Environment.getExternalStoragePublicDirectory(Environment.DIRECTORY_DOWNLOADS), "GADDAMAY")
                    if (!dir.exists()) dir.mkdirs()
                    FileOutputStream(File(dir, filename)).use { out -> out.write(bytes) }
                }

                runOnUiThread {
                    Toast.makeText(this@MainActivity, "Tersimpan ke Downloads/GADDAMAY/$filename", Toast.LENGTH_LONG).show()
                }
            } catch (e: Exception) {
                runOnUiThread {
                    Toast.makeText(this@MainActivity, "Gagal menyimpan berkas: ${e.message}", Toast.LENGTH_SHORT).show()
                }
            }
        }
    }
}
