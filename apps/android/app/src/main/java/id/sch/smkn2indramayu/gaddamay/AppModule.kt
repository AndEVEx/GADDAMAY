package id.sch.smkn2indramayu.gaddamay

import androidx.annotation.ColorInt
import androidx.annotation.DrawableRes

data class AppModule(
    val id: String,
    val title: String,
    val description: String,
    val badge: String,
    val path: String,
    val isGateServer: Boolean = false,
    val isExamMode: Boolean = false,
    @DrawableRes val iconRes: Int,
    @ColorInt val iconBgColor: Int,
    @ColorInt val badgeBgColor: Int,
    @ColorInt val badgeTextColor: Int
)
