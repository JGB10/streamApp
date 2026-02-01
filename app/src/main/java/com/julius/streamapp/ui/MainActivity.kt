package com.julius.streamapp.ui

import android.content.Intent
import android.os.Bundle
import androidx.appcompat.app.AppCompatActivity
import androidx.recyclerview.widget.LinearLayoutManager
import com.julius.streamapp.adapter.StreamAdapter
import com.julius.streamapp.databinding.ActivityMainBinding
import com.julius.streamapp.model.StreamItem
import com.julius.streamapp.network.RetrofitClient
import retrofit2.Call
import retrofit2.Callback
import retrofit2.Response

class MainActivity : AppCompatActivity() {

    private lateinit var binding: ActivityMainBinding

    override fun onCreate(savedInstanceState: Bundle?) {
        super.onCreate(savedInstanceState)
        binding = ActivityMainBinding.inflate(layoutInflater)
        setContentView(binding.root)

        binding.recyclerView.layoutManager = LinearLayoutManager(this)

        fetchStreams()
    }

    private fun fetchStreams() {
        RetrofitClient.apiService.getStreams().enqueue(object : Callback<List<StreamItem>> {
            override fun onResponse(call: Call<List<StreamItem>>, response: Response<List<StreamItem>>) {
                if (response.isSuccessful) {
                    val streams = response.body() ?: emptyList()
                    val adapter = StreamAdapter(streams) { stream ->
                        val intent = Intent(this@MainActivity, PlayerActivity::class.java)
                        intent.putExtra("STREAM_URL", stream.url)
                        startActivity(intent)
                    }
                    binding.recyclerView.adapter = adapter
                }
            }

            override fun onFailure(call: Call<List<StreamItem>>, t: Throwable) {
                t.printStackTrace()
            }
        })
    }
}
