<template>
  <div class="container mt-4">
    <h2 class="mb-3">Employee List</h2>
    
    <div class="mb-3">
      <a class="btn btn-primary" href="/add_employee" role="button">Add+</a>
    </div>

    <!-- ตารางแสดงข้อมูลพนักง -->
    <table class="table table-bordered table-striped">
      <thead class="table-primary">
       <tr>
            <th>รูปภาพ</th>
            <th>รหัส</th>
            <th>ชื่อ</th>
            <th>นามสกุล</th>
            <th>ที่อยู่</th>
            <th>เบอร์โทร</th>
            <th>ชื่อผู้ใช้</th>
            <th>แก้ไข/ลบ</th>
          </tr>
      </thead>
      <tbody>
            <tr v-for="employee in employees" :key="employee.employee_id">
            <td>{{ employee.image }}</td>
            <td>{{ employee.emp_id }}</td>
            <td>{{ employee.first_name }}</td>
            <td>{{ employee.last_name }}</td>
            <td>{{ employee.address }}</td>
            <td>{{ employee.phone }}</td>
          <td>
            <!-- เพิ่ม ปุ่มแก้ไข -->
            <button class="btn btn-warning btn-sm" @click="openEditModal(employee)"><i class="fa-solid fa-pen-to-square"></i>Edit</button> |      
            <!-- ปุ่มลบ -->
            <button class="btn btn-danger btn-sm" @click="deleteEmployee(employee.employee_id)"><i class="fa-solid fa-trash"></i>Delete</button>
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

    <!-- เพิ่ม Modal แก้ไขข้อมูล -->
    <div class="modal fade" id="editModal" tabindex="-1">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">Edit Employee</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body">
            <form @submit.prevent="updateEmployee">
              <div class="mb-3">
                <label class="form-label">ชื่อ</label>
                <input v-model="editEmployee.first_name" type="text" class="form-control" required>
              </div>
              <div class="mb-3">
                <label class="form-label">นามสกุล</label>
                <input v-model="editEmployee.last_name" type="text" class="form-control" required>
              </div>
               <div class="mb-3">
                <label class="form-label">ที่อยู่</label>
                <input v-model="editEmployee.address" type="text" class="form-control" required>
              </div>
              <div class="mb-3">
                <label class="form-label">เบอร์โทร</label>
                <input v-model="editEmployee.phone" type="text" class="form-control" required>
              </div>
              <div class="mb-3">
                <label class="form-label">รูปภาพ</label>
                <input v-model="editEmployee.image" type="text" class="form-control" required>
              </div>
              <button type="submit" class="btn btn-success">บันทึก</button>
            </form>
          </div>
        </div>
      </div>
    </div>

  </div>
</template>


<script>
import { ref, onMounted } from "vue";
import { Modal } from "bootstrap";   // เพิ่ม ✅ import Modal class

export default {
  name: "EmployeeList",
  setup() {
    const employees = ref([]);
    const loading = ref(true);
    const error = ref(null);
    const editEmployee = ref({});   //เพิ่ม
    let editModal;                  //เพิ่ม

    const fetchEmployees = async () => {
      try {
        const response = await fetch("http://localhost/final_67706862/api_php/employee_crud.php", {
          method: "GET",
          headers: { "Content-Type": "application/json" }
        });

        if (!response.ok) throw new Error("ไม่สามารถดึงข้อมูลได้");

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
      const modalEl = document.getElementById("editModal");     //เพิ่ม
      editModal = new Modal(modalEl);   // เพิ่ม ✅ ใช้ Modal ที่ import มา
    });

//เพิ่ม เปิด Popup Modal ***
    const openEditModal = (employee) => {
      editEmployee.value = { ...employee };
      editModal.show();
    };
// เพิ่มฟังก์ชั่นการแก้ไขข้อมูล ***
    const updateEmployee = async () => {
      try {
        const response = await fetch("http://localhost/final_67706862/employee_crud.php", {
          method: "PUT",
          headers: { "Content-Type": "application/json" },
          body: JSON.stringify(editEmployee.value)
        });

        const result = await response.json();

        if (result.success) {
          const index = employees.value.findIndex(c => c.emp_id === editEmployee.value.emp_id);
          if (index !== -1) employees.value[index] = { ...editEmployee.value };

          alert("แก้ไขข้อมูลสำเร็จ");
          editModal.hide();
        } else {
          alert(result.message);
        }
      } catch (err) {
        alert("เกิดข้อผิดพลาด: " + err.message);
      }
    };

//ฟังก์ชั่นการลบข้อมูล ***
    const deleteEmployee = async (id) => {
      if (!confirm("คุณต้องการลบข้อมูลนี้ใช่หรือไม่?")) return;

      try {
        const response = await fetch("http://localhost/final_67706862/employee_crud.php", {
          method: "DELETE",
          headers: { "Content-Type": "application/json" },
          body: JSON.stringify({ emp_id: id })
        });

        const result = await response.json();

        if (result.success) {
          employees.value = employees.value.filter(c => c.emp_id !== id);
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
      error,
      deleteEmployee,
      
      editEmployee,  //เพิ่ม
      openEditModal,  //เพิ่ม
      updateEmployee //เพิ่ม
    };
  }
};
</script>