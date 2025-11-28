<template>
    <div class="container mt-4">
      <h2 class="mb-3">Employee List</h2>
      
      <div class="mb-3">
        <a class="btn btn-primary" href="/add_employee" role="button">Add+</a>
      </div>
  
      <!-- ตารางแสดงข้อมูลลูกค้า -->
      <table class="table table-bordered table-striped">
        <thead class="table-primary">
          <tr>
            <th>รูปภาพ</th>
            <th>รหัส</th>
            <th>ชื่อ</th>
            <th>นามสกุล</th>
            <th>ที่อยู่</th>
            <th>เบอร์โทร</th>
            <th>แก้ไข/ลบ</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="employee in employees" :key="employee.emp_id">
            <td>{{ employee.image }}</td>
            <td>{{ employee.emp_id }}</td>
            <td>{{ employee.first_name }}</td>
            <td>{{ employee.last_name }}</td>
            <td>{{ employee.address }}</td>
            <td>{{ employee.phone }}</td>
<!-- เพิ่ม ปุ่มแก้ไข -->
    <td>
        <button class="btn btn-warning btn-sm" @click="openEditModal(employee)"><i class="fa-solid fa-pen-to-square"></i>Edit</button>
        <button class="btn btn-danger btn-sm" @click="deleteEmployee(employee.emp_id)"><i class="fa-solid fa-pen-to-square"></i>Delete</button>
     </td>
          </tr>
        </tbody>
      </table>
  
      <!-- Loading -->
      <div v-if="loading" class="text-center">
        <p>กำลังโหลดข้อมูล...</p>
      </div>
  
      <!-- Error -->
      <div v-if="error" class="alert alert-danger">
        {{ error }}
      </div>
    </div>
  </template>
  
  <script>
  import { ref, onMounted } from "vue";
  
  export default {
    name: "EmployeeList",
    setup() {
      const employees = ref([]);
      const loading = ref(true);
      const error = ref(null);
  
      // ฟังก์ชันดึงข้อมูลจาก API ด้วย GET
      const fetchEmployees = async () => {
        try {
          const response = await fetch("http://localhost/final_67706862/api_php/show_employee.php", {
            method: "GET",
            headers: {
              "Content-Type": "application/json"
            }
          });
  
          if (!response.ok) {
            throw new Error("ไม่สามารถดึงข้อมูลได้");
          }
  
          const result = await response.json();
          if (result.success) {
            employees.value = result.data;
          } else {
            error.value = result.message;
          }
  
        } catch (err) {
          error.value = err.message;
        } finally {
          loading.value = false;
        }
      };
  
      onMounted(() => {
        fetchEmployees();
      });
      
      
//ฟังก์ชั่นการลบข้อมูล ***
const deleteEmployee = async (id) => {
  if (!confirm("คุณต้องการลบข้อมูลนี้ใช่หรือไม่?")) return;

  try {
    const response = await fetch("http://localhost/final_67706862/api_php/api_employee.php", {
      method: "DELETE",
      headers: {
        "Content-Type": "application/json"
      },
      body: JSON.stringify({ employee_id: id })
    });

    const result = await response.json();

    if (result.success) {
      //ลบออกจาก employees ทันที (ไม่ต้องโหลดใหม่)
      employees.value = employees.value.filter(c => c.employee_id !== id);
      alert(result.message);
    } else {
      alert(result.message);
    }

  } catch (err) {
    alert("เกิดข้อผิดพลาด: " + err.message);
  }
};
      return {
        employees,
        loading,
        deleteEmployee,
        error
      };
    }
  };
  </script>
  
  