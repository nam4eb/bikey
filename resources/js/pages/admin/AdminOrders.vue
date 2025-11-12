<template>
  <div class="bg-slate-50 min-h-screen">
    <div class="container mx-auto px-4 py-8">
      <h1 class="text-3xl font-extrabold text-slate-800 mb-6">Quản lý đơn hàng</h1>

      <div class="bg-white rounded-lg shadow-sm p-4 mb-5 flex flex-wrap gap-3 items-end">
        <div>
          <label class="block text-xs text-slate-500">Từ khóa</label>
          <input v-model.trim="filters.keyword" type="text" class="rounded-md border-slate-300" placeholder="Mã đơn, tên KH, điện thoại, email" />
        </div>
        <div>
          <label class="block text-xs text-slate-500">Trạng thái đơn</label>
          <select v-model="filters.status" class="rounded-md border-slate-300">
            <option value="">Tất cả</option>
            <option v-for="s in statuses" :key="s" :value="s">{{ s }}</option>
          </select>
        </div>
        <div>
          <label class="block text-xs text-slate-500">Thanh toán</label>
          <select v-model="filters.payment_status" class="rounded-md border-slate-300">
            <option value="">Tất cả</option>
            <option v-for="s in paymentStatuses" :key="s" :value="s">{{ s }}</option>
          </select>
        </div>
        <button @click="load(1)" class="px-4 py-2 rounded-md bg-slate-800 text-white text-sm font-semibold">Lọc</button>
      </div>

      <div v-if="loading" class="text-slate-600">Đang tải...</div>
      <div v-else>
        <div v-if="error" class="p-4 rounded bg-red-50 text-red-700 mb-4">{{ error }}</div>

        <div class="overflow-x-auto bg-white rounded-lg shadow-sm">
          <table class="min-w-full text-sm">
            <thead class="bg-slate-100 text-slate-600">
              <tr>
                <th class="px-3 py-2 text-left">Mã đơn</th>
                <th class="px-3 py-2 text-left">Khách</th>
                <th class="px-3 py-2">Tổng</th>
                <th class="px-3 py-2">Thanh toán</th>
                <th class="px-3 py-2">Trạng thái</th>
                <th class="px-3 py-2">Cập nhật</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="o in orders.data" :key="o.id" class="border-t">
                <td class="px-3 py-2 whitespace-nowrap">
                  <router-link :to="{ name: 'admin.orders.show', params: { id: o.id } }" class="font-semibold text-blue-600 hover:underline">#{{ o.order_number }}</router-link>
                  <div class="text-xs text-slate-500">{{ formatDate(o.created_at) }}</div>
                </td>
                <td class="px-3 py-2">
                  <div class="font-medium">{{ o.customer_name }}</div>
                  <div class="text-xs text-slate-500">{{ o.customer_phone }} · {{ o.customer_email }}</div>
                </td>
                <td class="px-3 py-2 text-right font-semibold">{{ money(o.grand_total) }}</td>
                <td class="px-3 py-2 text-center">
                  <select v-model="o.payment_status" class="rounded border-slate-300 text-sm">
                    <option v-for="s in paymentStatuses" :key="s" :value="s">{{ s }}</option>
                  </select>
                </td>
                <td class="px-3 py-2 text-center">
                  <select v-model="o.status" class="rounded border-slate-300 text-sm">
                    <option v-for="s in statuses" :key="s" :value="s">{{ s }}</option>
                  </select>
                </td>
                <td class="px-3 py-2 text-center">
                  <button @click="updateOrder(o)" class="px-3 py-1 rounded bg-blue-600 text-white text-xs font-semibold" :disabled="savingId===o.id">{{ savingId===o.id?'Đang lưu...':'Lưu' }}</button>
                </td>
              </tr>
              <tr v-if="!orders.data?.length">
                <td colspan="6" class="px-3 py-6 text-center text-slate-500">Không có dữ liệu.</td>
              </tr>
            </tbody>
          </table>
        </div>

        <Pagination v-if="orders.meta?.last_page>1" class="mt-6" :meta="orders.meta" @page-changed="load" />
      </div>
    </div>
  </div>
</template>

<script setup>
import { reactive, ref } from 'vue';
import apiClient from '../../api';
import Pagination from '../../components/Pagination.vue';

const orders = ref({ data: [], meta: {} });
const loading = ref(false);
const error = ref('');
const savingId = ref(null);

const statuses = ['pending','confirmed','packing','shipped','delivered','cancelled'];
const paymentStatuses = ['unpaid','paid','refunded'];

const filters = reactive({ keyword: '', status: '', payment_status: '' });

async function load(page = 1) {
  loading.value = true; error.value='';
  const params = new URLSearchParams({ ...filters, page }).toString();
  try {
    const res = await apiClient.get(`/admin/orders?${params}`);
    orders.value = res.data;
  } catch (e) {
    error.value = e?.response?.status === 403 ? 'Bạn không có quyền truy cập' : 'Không thể tải danh sách.';
    orders.value = { data: [], meta: {} };
  } finally {
    loading.value = false;
  }
}

async function updateOrder(o) {
  try {
    savingId.value = o.id;
    await apiClient.put(`/admin/orders/${o.id}`, { status: o.status, payment_status: o.payment_status });
  } catch (e) {
    alert('Cập nhật thất bại');
  } finally {
    savingId.value = null;
  }
}

function money(v){ return new Intl.NumberFormat('vi-VN',{style:'currency',currency:'VND'}).format(v||0); }
function formatDate(v){ try{return new Date(v).toLocaleString('vi-VN');}catch{return v;} }

load(1);
</script>

