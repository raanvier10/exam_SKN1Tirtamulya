package com.exasatrya.mini

import android.app.Activity
import android.content.Intent
import android.graphics.Color
import android.graphics.Typeface
import android.graphics.drawable.GradientDrawable
import android.net.Uri
import android.os.Bundle
import android.view.Gravity
import android.view.View
import android.widget.Button
import android.widget.ImageView
import android.widget.LinearLayout
import android.widget.TextView
import android.widget.Toast
import com.google.mlkit.vision.barcode.common.Barcode
import com.google.mlkit.vision.codescanner.GmsBarcodeScannerOptions
import com.google.mlkit.vision.codescanner.GmsBarcodeScanning

class MainActivity : Activity() {

    companion object {
        private const val PORTAL_URL = "https://smkn1tirtamulya.site/portal"
        private const val PORTAL_HOST = "smkn1tirtamulya.site"
    }

    private lateinit var statusText: TextView
    private lateinit var scanButton: Button

    override fun onCreate(savedInstanceState: Bundle?) {
        super.onCreate(savedInstanceState)

        val navy = Color.parseColor("#142C5C")
        val bg = Color.parseColor("#F8FAFC")
        val slate600 = Color.parseColor("#475569")
        val borderColor = Color.parseColor("#E2E8F0")

        val root = LinearLayout(this).apply {
            orientation = LinearLayout.VERTICAL
            gravity = Gravity.CENTER
            setBackgroundColor(bg)
            setPadding(dp(24), dp(32), dp(24), dp(32))
        }

        val card = LinearLayout(this).apply {
            orientation = LinearLayout.VERTICAL
            setPadding(dp(24), dp(28), dp(24), dp(24))
            background = GradientDrawable().apply {
                setColor(Color.WHITE)
                cornerRadius = dp(16).toFloat()
                setStroke(dp(1), borderColor)
            }
        }

        val logoView = ImageView(this).apply {
            setImageResource(R.drawable.school_logo)
            scaleType = ImageView.ScaleType.FIT_CENTER
        }

        val eyebrow = TextView(this).apply {
            text = "SMKN 1 TIRTAMULYA"
            textSize = 11f
            setTypeface(typeface, Typeface.BOLD)
            letterSpacing = 0.08f
            setTextColor(slate600)
            gravity = Gravity.CENTER
            setPadding(0, dp(12), 0, 0)
        }

        val title = TextView(this).apply {
            text = "ExaSatrya"
            textSize = 23f
            setTypeface(typeface, Typeface.BOLD)
            setTextColor(navy)
            gravity = Gravity.CENTER
            setPadding(0, dp(2), 0, dp(8))
        }

        val desc = TextView(this).apply {
            text = "Browser ujian terproteksi. Masuk ke Portal Ujian atau pindai QR Code dari pengawas ruang."
            textSize = 13f
            setTextColor(slate600)
            gravity = Gravity.CENTER
            setLineSpacing(0f, 1.35f)
        }

        val portalButton = Button(this).apply {
            text = "Buka Portal Ujian"
            textSize = 14f
            isAllCaps = false
            setTypeface(typeface, Typeface.BOLD)
            setTextColor(Color.WHITE)
            minimumHeight = dp(48)
            background = GradientDrawable().apply {
                setColor(navy)
                cornerRadius = dp(12).toFloat()
            }
            setOnClickListener { openExamUrl(PORTAL_URL, PORTAL_HOST) }
        }

        scanButton = Button(this).apply {
            text = "Scan QR Ujian"
            textSize = 13.5f
            isAllCaps = false
            setTypeface(typeface, Typeface.BOLD)
            setTextColor(navy)
            minimumHeight = dp(46)
            background = GradientDrawable().apply {
                setColor(Color.WHITE)
                cornerRadius = dp(12).toFloat()
                setStroke(dp(1), borderColor)
            }
            setOnClickListener { startQrScan() }
        }

        statusText = TextView(this).apply {
            textSize = 12.5f
            setTextColor(Color.parseColor("#B91C1C"))
            visibility = View.GONE
            setPadding(0, dp(12), 0, 0)
        }

        val rulesNote = TextView(this).apply {
            text = "Proteksi aktif selama ujian: anti-screenshot, blokir tekan-lama, blokir salin, dan kunci layar penuh."
            textSize = 11.5f
            setTextColor(slate600)
            gravity = Gravity.CENTER
            setLineSpacing(0f, 1.3f)
            setPadding(0, dp(16), 0, 0)
        }

        val logoParams = LinearLayout.LayoutParams(dp(64), dp(64)).apply {
            gravity = Gravity.CENTER_HORIZONTAL
        }
        card.addView(logoView, logoParams)
        card.addView(eyebrow)
        card.addView(title)
        card.addView(desc)

        val portalBtnParams = LinearLayout.LayoutParams(
            LinearLayout.LayoutParams.MATCH_PARENT,
            dp(48)
        ).apply {
            topMargin = dp(20)
        }
        card.addView(portalButton, portalBtnParams)

        val scanBtnParams = LinearLayout.LayoutParams(
            LinearLayout.LayoutParams.MATCH_PARENT,
            dp(46)
        ).apply {
            topMargin = dp(10)
        }
        card.addView(scanButton, scanBtnParams)

        card.addView(statusText)
        card.addView(rulesNote)

        val cardParams = LinearLayout.LayoutParams(
            LinearLayout.LayoutParams.MATCH_PARENT,
            LinearLayout.LayoutParams.WRAP_CONTENT
        )
        root.addView(card, cardParams)
        setContentView(root)
    }

    private fun startQrScan() {
        statusText.visibility = View.GONE
        scanButton.isEnabled = false

        val options = GmsBarcodeScannerOptions.Builder()
            .setBarcodeFormats(Barcode.FORMAT_QR_CODE)
            .enableAutoZoom()
            .build()

        GmsBarcodeScanning.getClient(this, options)
            .startScan()
            .addOnSuccessListener { barcode ->
                scanButton.isEnabled = true
                val raw = barcode.rawValue?.trim().orEmpty()
                handleQrPayload(raw)
            }
            .addOnCanceledListener {
                scanButton.isEnabled = true
            }
            .addOnFailureListener { err ->
                scanButton.isEnabled = true
                showError("Gagal membuka scanner QR: ${err.localizedMessage ?: "Periksa Google Play Services"}")
            }
    }

    private fun handleQrPayload(raw: String) {
        if (raw.isEmpty()) {
            showError("QR Code kosong.")
            return
        }

        val uri = runCatching { Uri.parse(raw) }.getOrNull()
        if (uri == null || uri.scheme != "exasatrya" || uri.host != "exam") {
            showError("QR Code bukan token ujian resmi ExaSatrya.")
            return
        }

        val baseUrl = uri.getQueryParameter("u")?.trim()?.trimEnd('/').orEmpty()
        val examId = uri.getQueryParameter("e")?.trim().orEmpty()
        val sig = uri.getQueryParameter("s")?.trim().orEmpty()

        val parsedBase = runCatching { Uri.parse(baseUrl) }.getOrNull()
        val validScheme = parsedBase?.scheme == "http" || parsedBase?.scheme == "https"
        if (!validScheme || parsedBase?.host.isNullOrBlank() || examId.toLongOrNull() == null || sig.length < 8) {
            showError("Format token QR ujian tidak valid.")
            return
        }

        val enterUrl = "$baseUrl/app/enter?e=${Uri.encode(examId)}&s=${Uri.encode(sig)}"
        Toast.makeText(this, "Membuka ruang ujian aman...", Toast.LENGTH_SHORT).show()
        openExamUrl(enterUrl, parsedBase!!.host!!.lowercase())
    }

    private fun openExamUrl(url: String, host: String) {
        startActivity(
            Intent(this, ExamWebActivity::class.java).apply {
                putExtra(ExamWebActivity.EXTRA_URL, url)
                putExtra(ExamWebActivity.EXTRA_ALLOWED_HOST, host)
            }
        )
    }

    private fun showError(msg: String) {
        statusText.text = msg
        statusText.visibility = View.VISIBLE
    }

    private fun dp(value: Int): Int = (value * resources.displayMetrics.density).toInt()
}
