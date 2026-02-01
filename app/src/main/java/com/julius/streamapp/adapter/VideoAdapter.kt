package com.julius.streamapp.adapter

import android.view.LayoutInflater
import android.view.View
import android.view.ViewGroup
import android.widget.TextView
import androidx.recyclerview.widget.RecyclerView
import com.julius.streamapp.R
import com.julius.streamapp.model.VideoModel

class VideoAdapter(
    private var list: List<VideoModel>,
    private val onClick: (VideoModel) -> Unit
) : RecyclerView.Adapter<VideoAdapter.VideoViewHolder>() {

    inner class VideoViewHolder(itemView: View) : RecyclerView.ViewHolder(itemView) {
        val title: TextView = itemView.findViewById(R.id.videoTitle)
    }

    override fun onCreateViewHolder(parent: ViewGroup, viewType: Int): VideoViewHolder {
        val view = LayoutInflater.from(parent.context)
            .inflate(R.layout.item_video, parent, false)
        return VideoViewHolder(view)
    }

    override fun onBindViewHolder(holder: VideoViewHolder, position: Int) {
        val video = list[position]
        holder.title.text = video.title
        holder.itemView.setOnClickListener { onClick(video) }
    }

    override fun getItemCount(): Int = list.size

    fun updateList(newList: List<VideoModel>) {
        list = newList
        notifyDataSetChanged()
    }
}
