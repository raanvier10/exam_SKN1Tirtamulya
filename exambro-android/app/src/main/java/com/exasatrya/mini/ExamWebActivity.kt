package com.exasatrya.mini

import android.annotation.SuppressLint
import android.app.Activity
import android.app.AlertDialog
import android.content.Intent
import android.graphics.Color
import android.graphics.Typeface
import android.graphics.drawable.GradientDrawable
import android.os.Build
import android.os.Bundle
import android.os.Handler
import android.os.Looper
import android.view.ActionMode
import android.view.Gravity
import android.view.View
import android.view.WindowInsets
import android.view.WindowInsetsController
import android.view.WindowManager
import android.webkit.CookieManager
import android.webkit.WebResourceRequest
import android.webkit.WebSettings
import android.webkit.WebView
import android.webkit.WebViewClient
import android.widget.ImageButton
import android.widget.ImageView
import android.widget.LinearLayout
import android.widget.TextView
import android.widget.Toast
import android.window.OnBackInvokedCallback
import android.window.OnBackInvokedDispatcher
import java.text.SimpleDateFormat
import java.util.Date
import java.util.Locale
import java.util.TimeZone

class ExamWebActivity : Activity() {

    companion object {
        const val EXTRA_URL = "extra_url"
        const val EXTRA_ALLOWED_HOST = "extra_allowed_host"
        private const val APP_HEADER_NAME = "X-ExaSatrya-App"
        private const val APP_HEADER_VALUE = "ExaSatrya-Mini/1.0"
        private val EXTRA_HEADERS = mapOf(APP_HEADER_NAME to APP_HEADER_VALUE)
    }

    private lateinit var webView: WebView
    private lateinit var clockText: TextView
    private var allowedHost: String = ""
    private var isDialogOpen: Boolean = false
    private var isFinishingExam: Boolean = false

    private val clockHandler = Handler(Looper.getMainLooper())
    private val focusLossRunnable = Runnable {
        if (hasWindowFocus() || isDialogOpen || isFinishingExam || isFinishing) {
            return@Runnable
        }
        if (Build.VERSION.SDK_INT < Build.VERSION_CODES.S) {
            runCatching { sendBroadcast(Intent(Intent.ACTION_CLOSE_SYSTEM_DIALOGS)) }
        }
        if (::webView.isInitialized) {
            val currentUrl = webView.url.orEmpty()
            if (currentUrl.contains("/ujian/")) {
                webView.evaluateJavascript("window.dispatchEvent(new Event('blur'));", null)
            }
        }
        Toast.makeText(
            this,
            "Panel notifikasi / jendela luar terdeteksi selama ujian!",
            Toast.LENGTH_SHORT
        ).show()
    }
    private val clockFormat = SimpleDateFormat("HH:mm:ss", Locale.US).apply {
        timeZone = TimeZone.getTimeZone("Asia/Jakarta")
    }
    private val clockRunnable = object : Runnable {
        override fun run() {
            if (::clockText.isInitialized) {
                clockText.text = "${clockFormat.format(Date())} WIB"
            }
            clockHandler.postDelayed(this, 1000L)
        }
    }

    private val backCallback: Any? = if (Build.VERSION.SDK_INT >= Build.VERSION_CODES.TIRAMISU) {
        OnBackInvokedCallback {
            Toast.makeText(this, "Tombol kembali dinonaktifkan selama ujian.", Toast.LENGTH_SHORT).show()
        }
    } else {
        null
    }

    @SuppressLint("SetJavaScriptEnabled")
    override fun onCreate(savedInstanceState: Bundle?) {
        super.onCreate(savedInstanceState)

        // Blokir screenshot & screen recording di seluruh layar termasuk Google Form
        window.setFlags(
            WindowManager.LayoutParams.FLAG_SECURE,
            WindowManager.LayoutParams.FLAG_SECURE
        )
        window.addFlags(WindowManager.LayoutParams.FLAG_KEEP_SCREEN_ON)

        val targetUrl = intent.getStringExtra(EXTRA_URL).orEmpty()
        allowedHost = intent.getStringExtra(EXTRA_ALLOWED_HOST).orEmpty().lowercase()
        if (targetUrl.isEmpty() || allowedHost.isEmpty()) {
            finish()
            return
        }

        val cb = backCallback
        if (Build.VERSION.SDK_INT >= Build.VERSION_CODES.TIRAMISU && cb is OnBackInvokedCallback) {
            onBackInvokedDispatcher.registerOnBackInvokedCallback(
                OnBackInvokedDispatcher.PRIORITY_OVERLAY,
                cb
            )
        }

        val navy = Color.parseColor("#142C5C")

        val root = LinearLayout(this).apply {
            orientation = LinearLayout.VERTICAL
            setBackgroundColor(Color.WHITE)
        }

        val topBar = LinearLayout(this).apply {
            orientation = LinearLayout.HORIZONTAL
            gravity = Gravity.CENTER_VERTICAL
            setBackgroundColor(navy)
            setPadding(dp(16), dp(10), dp(16), dp(10))
        }

        if (Build.VERSION.SDK_INT >= Build.VERSION_CODES.P) {
            topBar.setOnApplyWindowInsetsListener { view, insets ->
                val cutoutTop = insets.displayCutout?.safeInsetTop ?: 0
                view.setPadding(dp(16), dp(10) + cutoutTop, dp(16), dp(10))
                insets
            }
        }

        clockText = TextView(this).apply {
            text = "${clockFormat.format(Date())} WIB"
            textSize = 14f
            setTypeface(typeface, Typeface.BOLD)
            setTextColor(Color.WHITE)
            fontFeatureSettings = "tnum"
        }

        val spacer = View(this)

        val exitBtn = ImageButton(this).apply {
            setImageResource(R.drawable.ic_exit_app)
            scaleType = ImageView.ScaleType.CENTER_INSIDE
            contentDescription = "Keluar Aplikasi"
            setPadding(dp(8), dp(8), dp(8), dp(8))
            background = GradientDrawable().apply {
                setColor(Color.parseColor("#24FFFFFF"))
                cornerRadius = dp(10).toFloat()
                setStroke(dp(1), Color.parseColor("#2EFFFFFF"))
            }
            setOnClickListener { confirmFinishAndExit() }
        }

        topBar.addView(clockText)
        topBar.addView(spacer, LinearLayout.LayoutParams(0, 0, 1f))
        topBar.addView(exitBtn, LinearLayout.LayoutParams(dp(40), dp(40)))

        webView = WebView(this).apply {
            isLongClickable = false
            isHapticFeedbackEnabled = false
            setOnLongClickListener { true }

            settings.apply {
                javaScriptEnabled = true
                domStorageEnabled = true
                setSupportZoom(false)
                builtInZoomControls = false
                displayZoomControls = false
                allowFileAccess = false
                allowContentAccess = false
                mixedContentMode = WebSettings.MIXED_CONTENT_COMPATIBILITY_MODE
                userAgentString = "$userAgentString ExaSatryaMini/1.0"
            }

            val currentWebView = this
            CookieManager.getInstance().apply {
                setAcceptCookie(true)
                setAcceptThirdPartyCookies(currentWebView, true)
            }

            webViewClient = object : WebViewClient() {
                override fun shouldOverrideUrlLoading(view: WebView?, request: WebResourceRequest?): Boolean {
                    val uri = request?.url ?: return true
                    val host = uri.host?.lowercase().orEmpty()
                    if (!isAllowedHost(host)) {
                        Toast.makeText(
                            this@ExamWebActivity,
                            "Akses ke domain luar diblokir selama ujian.",
                            Toast.LENGTH_SHORT
                        ).show()
                        return true
                    }
                    return false
                }

                override fun onPageFinished(view: WebView?, url: String?) {
                    super.onPageFinished(view, url)
                    CookieManager.getInstance().flush()
                    view?.evaluateJavascript(
                        """
                        (function() {
                            if (document.getElementById('exa-lock-css')) return;
                            var st = document.createElement('style');
                            st.id = 'exa-lock-css';
                            st.textContent = '*:not(input):not(textarea){-webkit-user-select:none!important;user-select:none!important;-webkit-touch-callout:none!important;-webkit-user-drag:none!important;}';
                            document.head.appendChild(st);
                        })();
                        """.trimIndent(),
                        null
                    )
                }
            }
        }

        root.addView(topBar, LinearLayout.LayoutParams(LinearLayout.LayoutParams.MATCH_PARENT, LinearLayout.LayoutParams.WRAP_CONTENT))
        root.addView(webView, LinearLayout.LayoutParams(LinearLayout.LayoutParams.MATCH_PARENT, 0, 1f))
        setContentView(root)

        enterImmersiveMode()
        runCatching { startLockTask() }

        webView.loadUrl(targetUrl, EXTRA_HEADERS)
    }

    override fun onResume() {
        super.onResume()
        enterImmersiveMode()
        clockHandler.removeCallbacks(clockRunnable)
        clockHandler.post(clockRunnable)
        if (isInMultiWindowMode) {
            Toast.makeText(this, "Mode split-screen dilarang selama ujian.", Toast.LENGTH_LONG).show()
            finish()
        }
    }

    override fun onPause() {
        super.onPause()
        CookieManager.getInstance().flush()
        clockHandler.removeCallbacks(clockRunnable)
    }

    override fun onDestroy() {
        clockHandler.removeCallbacks(clockRunnable)
        clockHandler.removeCallbacks(focusLossRunnable)
        val cb = backCallback
        if (Build.VERSION.SDK_INT >= Build.VERSION_CODES.TIRAMISU && cb is OnBackInvokedCallback) {
            runCatching { onBackInvokedDispatcher.unregisterOnBackInvokedCallback(cb) }
        }
        super.onDestroy()
    }

    override fun onWindowFocusChanged(hasFocus: Boolean) {
        super.onWindowFocusChanged(hasFocus)
        if (hasFocus) {
            clockHandler.removeCallbacks(focusLossRunnable)
            enterImmersiveMode()
        } else if (!isDialogOpen && !isFinishingExam) {
            clockHandler.removeCallbacks(focusLossRunnable)
            clockHandler.postDelayed(focusLossRunnable, 350L)
        }
    }

    override fun onActionModeStarted(mode: ActionMode?) {
        super.onActionModeStarted(mode)
        // Tutup paksa toolbar floating Android (Salin / Bagikan / Google Lens)
        mode?.finish()
    }

    @Deprecated("Deprecated in Java")
    override fun onBackPressed() {
        // Blokir total tombol Back fisik maupun gesture selama di halaman ujian
        Toast.makeText(this, "Tombol kembali dinonaktifkan. Gunakan ikon keluar di kanan atas untuk keluar.", Toast.LENGTH_SHORT).show()
    }

    private fun confirmFinishAndExit() {
        isDialogOpen = true
        AlertDialog.Builder(this)
            .setTitle("Keluar Aplikasi?")
            .setMessage("Pastikan Anda sudah menekan Kirim (Submit) pada soal dan menyelesaikan sesi ujian sebelum keluar.")
            .setNegativeButton("Lanjut Ujian", null)
            .setPositiveButton("Ya, Keluar") { _, _ ->
                isFinishingExam = true
                runCatching { stopLockTask() }
                finish()
            }
            .setOnDismissListener { isDialogOpen = false }
            .show()
    }

    private fun isAllowedHost(host: String): Boolean {
        if (host.isEmpty()) return false
        if (host == allowedHost || host == "www.$allowedHost" || host.endsWith(".$allowedHost")) return true
        return host == "docs.google.com" ||
            host == "forms.gle" ||
            host == "accounts.google.com" ||
            host.endsWith(".gstatic.com") ||
            host.endsWith(".googleusercontent.com")
    }

    @Suppress("DEPRECATION")
    private fun enterImmersiveMode() {
        if (Build.VERSION.SDK_INT >= Build.VERSION_CODES.R) {
            window.setDecorFitsSystemWindows(false)
            window.insetsController?.let { controller ->
                controller.hide(WindowInsets.Type.statusBars() or WindowInsets.Type.navigationBars())
                controller.systemBarsBehavior =
                    WindowInsetsController.BEHAVIOR_SHOW_TRANSIENT_BARS_BY_SWIPE
            }
        } else {
            window.decorView.systemUiVisibility = (
                View.SYSTEM_UI_FLAG_IMMERSIVE_STICKY
                    or View.SYSTEM_UI_FLAG_FULLSCREEN
                    or View.SYSTEM_UI_FLAG_HIDE_NAVIGATION
                    or View.SYSTEM_UI_FLAG_LAYOUT_STABLE
                    or View.SYSTEM_UI_FLAG_LAYOUT_FULLSCREEN
                    or View.SYSTEM_UI_FLAG_LAYOUT_HIDE_NAVIGATION
                )
        }
    }

    private fun dp(value: Int): Int = (value * resources.displayMetrics.density).toInt()
}
