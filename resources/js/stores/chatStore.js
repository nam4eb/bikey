import { defineStore } from 'pinia';
import apiClient from '../api';

export const useChatStore = defineStore('chat', {
  state: () => ({
    conversation: null,
    messages: [],
    loading: false,
    lastId: 0,
    guestToken: localStorage.getItem('guest_token') || null,
  }),

  getters: {
    hasConversation: (state) => !!state.conversation,
  },

  actions: {
    getAuthHeaders() {
      const headers = {};
      if (this.guestToken) headers['X-Guest-Token'] = this.guestToken;
      return { headers };
    },

    async start() {
      this.loading = true;
      try {
        const config = this.getAuthHeaders();
        const res = await apiClient.post('/chat/start', {}, config);
        const data = res.data;
        if (data.guest_token) {
          this.guestToken = data.guest_token;
          localStorage.setItem('guest_token', this.guestToken);
        }
        this.conversation = data.conversation;
        this.messages = Array.isArray(data.messages) ? data.messages : [];
        this.lastId = this.messages.length ? this.messages[this.messages.length - 1].id : 0;
      } catch (e) {
        console.error('Chat start failed', e);
      } finally {
        this.loading = false;
      }
    },

    async fetchMessages() {
      if (!this.conversation) return;
      try {
        const config = this.getAuthHeaders();
        const url = `/chat/${this.conversation.id}/messages?after_id=${this.lastId || 0}`;
        const res = await apiClient.get(url, config);
        const newMsgs = Array.isArray(res.data) ? res.data : [];
        if (newMsgs.length) {
          this.messages.push(...newMsgs);
          this.lastId = this.messages[this.messages.length - 1].id;
        }
      } catch (e) {
        console.error('Fetch messages failed', e);
      }
    },

    async sendMessage(content) {
      if (!this.conversation || !content?.trim()) return;
      try {
        const config = this.getAuthHeaders();
        const res = await apiClient.post(`/chat/${this.conversation.id}/messages`, { content }, config);
        const msg = res.data;
        this.messages.push(msg);
        this.lastId = msg.id;
        return msg;
      } catch (e) {
        console.error('Send message failed', e);
      }
    },
  },
});

