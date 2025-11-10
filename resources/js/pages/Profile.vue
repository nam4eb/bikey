<template>
  <div class="bg-slate-50 min-h-screen">
    <div class="container mx-auto px-4 py-8">
      <h1 class="text-3xl font-extrabold text-slate-800">Hồ sơ của bạn</h1>
      <p class="text-slate-500 mt-1">Xem và cập nhật thông tin tài khoản.</p>

      <div class="mt-8 grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2">
          <div class="bg-white rounded-xl shadow p-6">
            <h2 class="text-xl font-bold text-slate-800">Thông tin cá nhân</h2>

            <form class="mt-6 space-y-5" @submit.prevent="onSubmitProfile">
              <div>
                <label class="block text-sm font-medium text-slate-700">Họ và tên</label>
                <input v-model="form.name" type="text" class="mt-1 input" placeholder="Nguyễn Văn A" required />
              </div>
              <div>
                <label class="block text-sm font-medium text-slate-700">Email</label>
                <input v-model="form.email" type="email" class="mt-1 input" placeholder="you@example.com" required />
              </div>
              <div>
                <label class="block text-sm font-medium text-slate-700">Số điện thoại</label>
                <input v-model="form.phone" type="tel" class="mt-1 input" placeholder="09xx xxx xxx" />
              </div>
              <div>
                <label class="block text-sm font-medium text-slate-700">Địa chỉ</label>
                <input v-model="form.address" type="text" class="mt-1 input" placeholder="Số nhà, đường, phường/xã, quận/huyện, tỉnh/thành" />
              </div>

              <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="btn-primary" :disabled="savingProfile">
                  <span v-if="!savingProfile">Lưu thay đổi</span>
                  <span v-else>Đang lưu...</span>
                </button>
                <span v-if="profileMessage" :class="profileMessageClass">{{ profileMessage }}</span>
              </div>
            </form>
          </div>

          <div class="bg-white rounded-xl shadow p-6 mt-8">
            <h2 class="text-xl font-bold text-slate-800">Đổi mật khẩu</h2>
            <form class="mt-6 space-y-5" @submit.prevent="onSubmitPassword">
              <div>
                <label class="block text-sm font-medium text-slate-700">Mật khẩu hiện tại</label>
                <input v-model="passwordForm.current_password" type="password" class="mt-1 input" autocomplete="current-password" required />
              </div>
              <div>
                <label class="block text-sm font-medium text-slate-700">Mật khẩu mới</label>
                <input v-model="passwordForm.password" type="password" class="mt-1 input" autocomplete="new-password" minlength="6" required />
              </div>
              <div>
                <label class="block text-sm font-medium text-slate-700">Xác nhận mật khẩu mới</label>
                <input v-model="passwordForm.password_confirmation" type="password" class="mt-1 input" autocomplete="new-password" minlength="6" required />
              </div>

              <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="btn-primary" :disabled="changingPassword">
                  <span v-if="!changingPassword">Cập nhật mật khẩu</span>
                  <span v-else>Đang cập nhật...</span>
                </button>
                <span v-if="passwordMessage" :class="passwordMessageClass">{{ passwordMessage }}</span>
              </div>
            </form>
          </div>
        </div>

        <div>
          <div class="bg-white rounded-xl shadow p-6">
            <h3 class="text-lg font-bold text-slate-800">Tài khoản</h3>
            <ul class="mt-4 space-y-2 text-slate-600">
              <li><span class="font-medium">Trạng thái:</span> <span class="ml-1" :class="{ 'text-green-600': isAuthenticated }">{{ isAuthenticated ? 'Đã đăng nhập' : 'Khách' }}</span></li>
              <li v-if="user"><span class="font-medium">Tham gia:</span> <span class="ml-1">{{ formatDate(user.created_at) }}</span></li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { reactive, computed, ref, watch } from 'vue';
import { useAuthStore } from '../stores/authStore';
import { useRouter } from 'vue-router';

const router = useRouter();
const authStore = useAuthStore();

const user = computed(() => authStore.user);
const isAuthenticated = computed(() => authStore.isAuthenticated);

const form = reactive({
  name: user.value?.name || '',
  email: user.value?.email || '',
  phone: user.value?.phone || '',
  address: user.value?.address || '',
});

watch(user, (u) => {
  if (u) {
    form.name = u.name || '';
    form.email = u.email || '';
    form.phone = u.phone || '';
    form.address = u.address || '';
  }
});

const savingProfile = ref(false);
const profileMessage = ref('');
const profileMessageClass = computed(() => profileMessage.value.includes('thành công') ? 'text-green-600' : 'text-red-600');

async function onSubmitProfile() {
  try {
    savingProfile.value = true;
    profileMessage.value = '';
    await authStore.updateProfile({ ...form });
    profileMessage.value = 'Cập nhật thông tin thành công';
  } catch (e) {
    profileMessage.value = e?.response?.data?.message || 'Không thể cập nhật, vui lòng thử lại';
  } finally {
    savingProfile.value = false;
  }
}

const passwordForm = reactive({
  current_password: '',
  password: '',
  password_confirmation: '',
});
const changingPassword = ref(false);
const passwordMessage = ref('');
const passwordMessageClass = computed(() => passwordMessage.value.includes('thành công') ? 'text-green-600' : 'text-red-600');

async function onSubmitPassword() {
  if (passwordForm.password !== passwordForm.password_confirmation) {
    passwordMessage.value = 'Mật khẩu xác nhận không khớp';
    return;
  }
  try {
    changingPassword.value = true;
    passwordMessage.value = '';
    await authStore.changePassword({ ...passwordForm });
    passwordMessage.value = 'Đổi mật khẩu thành công';
    passwordForm.current_password = '';
    passwordForm.password = '';
    passwordForm.password_confirmation = '';
  } catch (e) {
    passwordMessage.value = e?.response?.data?.message || 'Không thể đổi mật khẩu, vui lòng thử lại';
  } finally {
    changingPassword.value = false;
  }
}

function formatDate(value) {
  if (!value) return '';
  try {
    const d = new Date(value);
    return d.toLocaleDateString('vi-VN');
  } catch {
    return value;
  }
}
</script>

<style scoped>
.input {
  @apply block w-full rounded-lg border border-slate-200 px-3 py-2.5 text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500;
}
.btn-primary {
  @apply inline-flex items-center justify-center rounded-lg bg-blue-600 px-5 py-2.5 font-semibold text-white shadow hover:bg-blue-700 transition-colors disabled:opacity-50 disabled:cursor-not-allowed;
}
</style>

