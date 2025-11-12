<template>
  <div class="bg-slate-50 min-h-screen">
    <div class="container mx-auto px-4 py-8">
      <router-link :to="{ name: 'admin.orders' }" class="text-sm text-blue-600 hover:underline">← Quay lại danh sách</router-link>
      <h1 class="text-3xl font-extrabold text-slate-800 mt-2">Chi tiết đơn hàng</h1>

      <div v-if="loading" class="mt-6 text-slate-600">Đang tải...</div>
      <div v-else-if="error" class="mt-6 p-4 rounded bg-red-50 text-red-700">{{ error }}</div>
      <div v-else-if="order" class="mt-6 grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2 space-y-6">
          <!-- Left: Items -->
          <div class="bg-white rounded-lg shadow-sm p-6">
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

            <div class="mt-6 grid grid-cols-2 gap-4 text-sm">
              <div class="bg-slate-50 rounded p-4">
                <div class="text-slate-500">Khách hàng</div>
                <div class="font-semibold">{{ order.customer_name }}</div>
                <div class="text-slate-600">{{ order.customer_phone }}</div>
                <div class="text-slate-600">{{ order.customer_email }}</div>
              </div>
              <div class="bg-slate-50 rounded p-4">
                <div class="text-slate-500">Giao đến</div>
                <div class="font-semibold">{{ fullAddress(order.shipping_address) }}</div>
              </div>
            </div>
          </div>

          <!-- History Timeline -->
          <div class="bg-white rounded-lg shadow-sm p-6">
            <h3 class="font-bold text-slate-800 mb-4">Lịch sử đơn hàng</h3>
            <div class="space-y-4 text-sm">
              <div v-for="h in order.histories" :key="h.id" class="flex gap-3">
                <div class="text-slate-400 text-xs whitespace-nowrap">{{ formatDate(h.created_at) }}</div>
                <div class="flex-1">
                  <div class="font-medium text-slate-700">{{ h.event }}</div>
                  <div v-if="h.data && Object.keys(h.data).length" class="text-xs text-slate-500 bg-slate-50 p-1 rounded mt-1 font-mono">{{ h.data }}</div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Right: Controls -->
        <div class="bg-white rounded-lg shadow-sm p-6 space-y-6">
          <div>
            <div class="text-slate-500 text-sm">Thanh toán</div>
            <div class="font-semibold">{{ order.payment_status }} <span class="text-slate-400">({{ (order.payment_method || '').toUpperCase() }})</span></div>
          </div>

          <div>
            <div class="text-slate-500 text-sm mb-1">Trạng thái đơn</div>
            <div class="flex flex-col gap-2">
              <div v-for="(s, idx) in statuses" :key="s" class="flex items-center gap-2">
                <span :class="['h-2 w-2 rounded-full', idx <= currentStatusIndex ? 'bg-green-500' : 'bg-slate-300']"></span>
                <span class="text-sm" :class="{ 'font-semibold': order.status===s }">{{ s }}</span>
              </div>
            </div>
            <div class="mt-3">
              <select v-model="order.status" class="rounded border-slate-300 text-sm">
                <option v-for="s in statuses" :key="s" :value="s">{{ s }}</option>
              </select>
              <button @click="saveBasic" :disabled="saving" class="ml-2 px-3 py-1 rounded bg-blue-600 text-white text-xs font-semibold">Cập nhật</button>
            </div>
          </div>

          <div class="grid grid-cols-2 gap-3">
            <div>
              <label class="block text-xs text-slate-500 mb-1">Đơn vị vận chuyển</label>
              <input v-model.trim="order.shipment_provider" type="text" class="w-full rounded border-slate-300 px-2 py-1 text-sm" placeholder="GHN, GHTK..."/>
            </div>
            <div>
              <label class="block text-xs text-slate-500 mb-1">Mã vận đơn</label>
              <input v-model.trim="order.tracking_number" type="text" class="w-full rounded border-slate-300 px-2 py-1 text-sm" placeholder="Mã tracking"/>
            </div>
          </div>
          <button @click="saveShipping" :disabled="saving" class="px-3 py-1 rounded bg-blue-600 text-white text-xs font-semibold">Lưu vận chuyển</button>

          <div>
            <label class="block text-xs text-slate-500 mb-1">Ghi chú</label>
            <textarea v-model="order.notes" rows="4" class="w-full rounded border-slate-300 px-2 py-1 text-sm"></textarea>
            <button @click="saveNotes" :disabled="saving" class="mt-2 px-3 py-1 rounded bg-blue-600 text-white text-xs font-semibold">Lưu ghi chú</button>
          </div>

          <div class="pt-4 border-t">
            <div class="flex items-center justify-between text-sm">
              <span class="text-slate-500">Tổng cộng</span>
              <span class="font-bold text-red-600 text-lg">{{ money(order.grand_total) }}</span>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
</template>

<script setup>
import { computed, ref, onMounted } from 'vue';
import { useRoute } from 'vue-router';
import apiClient from '../../api';

const route = useRoute();
const id = route.params.id;

const order = ref(null);
const loading = ref(false);
const saving = ref(false);
const error = ref('');

const statuses = ['pending','confirmed','packing','shipped','delivered','cancelled'];
const currentStatusIndex = computed(() => Math.max(0, statuses.indexOf(order.value?.status || 'pending')));

onMounted(load);

async function load(){
  loading.value = true; error.value='';
  try {
    const res = await apiClient.get(`/admin/orders/${id}`);
    order.value = res.data;
  } catch (e) {
    error.value = e?.response?.status === 403 ? 'Bạn không có quyền' : 'Không thể tải đơn hàng';
  } finally {
    loading.value = false;
  }
}

async function saveBasic(){ await update({ status: order.value.status }); }
async function saveShipping(){ await update({ tracking_number: order.value.tracking_number, shipment_provider: order.value.shipment_provider }); }
async function saveNotes(){ await update({ notes: order.value.notes }); }

async function update(payload){
  try {
    saving.value = true;
    await apiClient.put(`/admin/orders/${id}`, payload);
  } catch (e) {
    alert('Cập nhật thất bại');
  } finally {
    saving.value = false;
  }
}

function money(v){ return new Intl.NumberFormat('vi-VN',{style:'currency',currency:'VND'}).format(v||0); }
function formatDate(v){ try{return new Date(v).toLocaleString('vi-VN');}catch{return v;} }
function fullAddress(addr){ if(!addr) return ''; return [addr.line1, addr.ward, addr.district, addr.province].filter(Boolean).join(', '); }
</script>

