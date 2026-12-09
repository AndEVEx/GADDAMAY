package id.sch.smkn2indramayu.gaddamay

import android.graphics.drawable.GradientDrawable
import android.view.LayoutInflater
import android.view.ViewGroup
import androidx.recyclerview.widget.RecyclerView
import id.sch.smkn2indramayu.gaddamay.databinding.ItemAppMenuBinding

class AppMenuAdapter(
    private val items: List<AppModule>,
    private val onClick: (AppModule) -> Unit
) : RecyclerView.Adapter<AppMenuAdapter.ViewHolder>() {

    inner class ViewHolder(val binding: ItemAppMenuBinding) : RecyclerView.ViewHolder(binding.root)

    override fun onCreateViewHolder(parent: ViewGroup, viewType: Int): ViewHolder {
        val binding = ItemAppMenuBinding.inflate(LayoutInflater.from(parent.context), parent, false)
        return ViewHolder(binding)
    }

    override fun onBindViewHolder(holder: ViewHolder, position: Int) {
        val item = items[position]
        with(holder.binding) {
            tvAppTitle.text = item.title
            tvAppDesc.text = item.description
            tvBadge.text = item.badge
            ivAppIcon.setImageResource(item.iconRes)

            val iconShape = GradientDrawable().apply {
                shape = GradientDrawable.RECTANGLE
                cornerRadius = 24f
                setColor(item.iconBgColor)
            }
            iconBg.background = iconShape

            val badgeShape = GradientDrawable().apply {
                shape = GradientDrawable.RECTANGLE
                cornerRadius = 20f
                setColor(item.badgeBgColor)
            }
            tvBadge.background = badgeShape
            tvBadge.setTextColor(item.badgeTextColor)

            cardApp.setOnClickListener { onClick(item) }
        }
    }

    override fun getItemCount(): Int = items.size
}
