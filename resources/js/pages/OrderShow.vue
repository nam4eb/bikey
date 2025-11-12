<template>
  <div class="bg-slate-50 min-h-screen">
    <div class="container mx-auto px-4 py-10">
      <router-link :to="{ name: 'orders.index' }" class="text-sm text-blue-600 hover:underline">← Quay lại danh sách đơn</router-link>
      <h1 class="text-3xl font-extrabold text-slate-800 mt-2">Chi tiết đơn hàng</h1>

      <div v-if="loading" class="mt-6 text-slate-600">Đang tải...</div>
      <div v-else-if="order" class="mt-6 grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2 bg-white rounded-lg shadow-sm p-6">
          <div class="flex items-center justify-between">
            <div>
              <div class="text-slate-500 text-sm">Mã đơn</div>
              <div class="text-xl font-bold">#{{ order.order_number }}</div>
            </div>
            <div class="text-right">
              <div class="text-slate-500 text-sm">Ngày đặt</div>
              <div class="font-semibold">{{ formatDate(order.created_at) }}</div>
            </div>
          </div>

          <div class="mt-6">
            <table class="w-full text-sm">
              <thead>
                <tr class="text-left text-slate-500 border-b">
                  <th class="py-2">Sản phẩm</th>
                  <th class="py-2 text-center">SL</th>
                  <th class="py-2 text-right">Đơn giá</th>
                  <th class="py-2 text-right">Thành tiền</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="it in order.items" :key="it.id" class="border-b last:border-0">
                  <td class="py-2">{{ it.product_name }} <span class="text-slate-400">({{ it.sku }})</span></td>
                  <td class="py-2 text-center">{{ it.quantity }}</td>
                  <td class="py-2 text-right">{{ money(it.unit_price) }}</td>
                  <td class="py-2 text-right">{{ money(it.line_total || it.unit_price * it.quantity) }}</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm p-6 space-y-4">
          <div>
            <div class="text-slate-500 text-sm">Trạng thái đơn</div>
            <div class="font-semibold">{{ order.status }}</div>
          </div>
          <div>
            <div class="text-slate-500 text-sm">Thanh toán</div>
            <div class="font-semibold">{{ order.payment_status }} ({{ order.payment_method?.toUpperCase() }})</div>
          </div>
          <div>
            <div class="text-slate-500 text-sm">Tổng cộng</div>
            <div class="text-xl font-bold text-red-600">{{ money(order.grand_total) }}</div>
          </div>
          <div>
            <div class="text-slate-500 text-sm">Giao đến</div>
            <div class="font-medium">{{ fullAddress(order.shipping_address) }}</div>
          </div>
        </div>
      </div>

      <div v-else class="mt-6 text-slate-600">Không tìm thấy đơn hàng.</div>
    </div>
  </div>
</template>

<script setup>
import { onMounted, ref } from 'vue';
import apiClient from '../api';

const props = defineProps({ id: String });

const order = ref(null);
const loading = ref(false);

onMounted(() => fetchOrder());

async function fetchOrder() {
  loading.value = true;
  try {
    const res = await apiClient.get(`/orders/${props.id}`);
    order.value = res.data;
  } finally {
    loading.value = false;
  }
}

function money(v) {
  return new Intl.NumberFormat('vi-VN', { style: 'currency', currency: 'VND' }).format(v || 0);
}
function formatDate(value) {
  try { return new Date(value).toLocaleString('vi-VN'); } catch { return value; }
}
function fullAddress(addr) {
  if (!addr) return '';
  return [addr.line1, addr.ward, addr.district, addr.province].filter(Boolean).join(', ');
}
</script>

