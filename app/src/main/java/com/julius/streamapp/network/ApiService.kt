package com.julius.streamapp.network

import com.julius.streamapp.model.StreamItem
import com.julius.streamapp.model.User
import com.julius.streamapp.model.LoginResponse
import retrofit2.Call
import retrofit2.http.Body
import retrofit2.http.GET
import retrofit2.http.POST

interface ApiService {

    // Login endpoint
    @POST("login")
    fun loginUser(@Body user: User): Call<LoginResponse>

    // Register endpoint
    @POST("register")
    fun registerUser(@Body user: User): Call<LoginResponse>

    // Get streams endpoint
    @GET("streams")
    fun getStreams(): Call<List<StreamItem>>
}
