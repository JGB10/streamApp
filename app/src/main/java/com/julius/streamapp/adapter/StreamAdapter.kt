package com.julius.streamapp.adapter

import android.view.LayoutInflater
import android.view.View
import android.view.ViewGroup
import android.widget.ImageView
import android.widget.TextView
import androidx.recyclerview.widget.RecyclerView
import com.julius.streamapp.R
import com.julius.streamapp.model.StreamItem
import com.bumptech.glide.Glide

class StreamAdapter(
    private val streams: List<StreamItem>,
    private val onItemClick: (StreamItem) -> Unit
) : RecyclerView.Adapter<StreamAdapter.StreamViewHolder>() {

    inner class StreamViewHolder(itemView: View) : RecyclerView.ViewHolder(itemView) {
        val title: TextView = itemView.findViewById(R.id.tvTitle)
        val thumbnail: ImageView = itemView.findViewById(R.id.ivThumbnail)
    }

    override fun onCreateViewHolder(parent: ViewGroup, viewType: Int): StreamViewHolder {
        val view = LayoutInflater.from(parent.context)
            .inflate(R.layout.item_stream, parent, false)
        return StreamViewHolder(view)
    }

    override fun onBindViewHolder(holder: StreamViewHolder, position: Int) {
        val stream = streams[position]
        holder.title.text = stream.title
        Glide.with(holder.itemView.context)
            .load(stream.thumbnail)
            .into(holder.thumbnail)

        holder.itemView.setOnClickListener {
            onItemClick(stream)
        }
    }

    override fun getItemCount() = streams.size
}
