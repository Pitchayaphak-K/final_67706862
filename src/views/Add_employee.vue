
<template>
  <div class="container mt-4 col-md-4 bg-body-secondary ">
    <h2 class="text-center mb-3">Add Employee</h2>
    <form @submit.prevent="addEmployee">
      <div class="mb-2">
        <input v-model="employee.first_name" class="form-control" placeholder="First Name" required />
      </div>
      <div class="mb-2">
        <input v-model="employee.last_name" class="form-control" placeholder="Last Name" required />
      </div>
       <div class="mb-2">
        <input v-model="employee.address" class="form-control" placeholder="Address" required />
      </div>
      <div class="mb-2">
        <input v-model="employee.phone" class="form-control" placeholder="Phone" required />
      </div>
        <div class="mb-2">
     <!-- ใช้ @change อ่านไฟล์ -->
        <input type="file" @change="onFileChange" ref="fileInput" required />
      </div>
      
      <div class="text-center mt-4 ">
      <button type="submit" class="btn btn-primary mb-4">Add</button> &nbsp;
      <button type="reset" class="btn btn-secondary mb-4">Cancel</button>
      </div>
    </form>

    <div v-if="message" class="alert alert-info mt-3">
      {{ message }}
    </div>
  </div>
</template>


<script>
export default {
  data() {
    return {
      employee: {
        first_name: "",
        last_name: "",
        address: "",
        phone: "",
        image: ""
      },
      message: ""
    };
  },
  methods: {
    async addEmployee() {
      try {
        const res = await fetch("http://localhost/final_67706862/api_php/add_employee.php", {
          method: "POST",
          headers: { "Content-Type": "application/json" },
          body: JSON.stringify(this.employee)
        });
        const data = await res.json();
        this.message = data.message;

        if (data.success) {
          // ✅ เคลียร์ข้อมูลใน textbox หลังบันทึกสำเร็จ
          this.employee = { first_name: "", last_name: "", address: "", phone: "", image: "" };
        }

      } catch (err) {
        this.message = "เกิดข้อผิดพลาด: " + err.message;
      }
    }
  }
}
</script>