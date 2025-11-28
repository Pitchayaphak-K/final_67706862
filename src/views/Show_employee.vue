<template>
  <div class="container my-5">
    <!-- หัวข้อหลัก -->
    <h2 class="text-center mb-4">Employee List</h2>

    <!-- ใช้ Bootstrap แบ่ง row -->
    <div class="row">
      <!-- วน loop แสดงสินค้าแต่ละตัว ด้วย v-for -->
      <div class="col-md-3" v-for="employee in employees" :key="emp.id">

        <!-- card แสดงข้อมูลสินค้า -->
        <div class="card shadow-sm mb-4">
          <!-- แสดงรูปสินค้า โดย path รูปมาจาก server -->
          <img
            :src="'http://localhost/final_67706862/api_php/uploads/' + employee.image"
            width="70%"
            height="300"
            class="card-img-top"
            :alt="employee.first_name"
          >

          <!-- เนื้อหาใน card -->
          <div class="card-body text-center">
            <h5 class="card-title">{{ employee.first_name }}</h5> <h5 class="card-title">{{ employee.last_name }}</h5> 
            <p class="card-text">{{ employee.phone }}</p>      
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

