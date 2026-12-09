package id.sch.smkn2indramayu.gaddamay

import android.content.Context

class ServerConfigManager(context: Context) {

    private val prefs = context.getSharedPreferences("gaddamay_server_prefs", Context.MODE_PRIVATE)

    fun getMainServerUrl(): String {
        val raw = prefs.getString("main_server_url", "http://10.0.2.2:8000") ?: "http://10.0.2.2:8000"
        return raw.trim().trimEnd('/')
    }

    fun getGateServerUrl(): String {
        val raw = prefs.getString("gate_server_url", "http://10.0.2.2:8080") ?: "http://10.0.2.2:8080"
        return raw.trim().trimEnd('/')
    }

    fun saveServers(mainUrl: String, gateUrl: String) {
        prefs.edit()
            .putString("main_server_url", normalizeUrl(mainUrl))
            .putString("gate_server_url", normalizeUrl(gateUrl))
            .apply()
    }

    private fun normalizeUrl(input: String): String {
        var clean = input.trim().trimEnd('/')
        if (clean.isNotEmpty() && !clean.startsWith("http://") && !clean.startsWith("https://")) {
            clean = "http://$clean"
        }
        return clean
    }
}
