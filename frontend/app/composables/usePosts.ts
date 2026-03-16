import { ref } from 'vue'

export const usePosts = () => {
  const posts = ref([])
  const post = ref(null)
  const { public: { APP_ENV, WEBAPI_URL, APPAPI_URL } } = useRuntimeConfig()
  const apiUrl = APP_ENV === 'mobile' ? APPAPI_URL : WEBAPI_URL

  // Get all posts (public)
  const fetchPosts = async () => {
    const response = await $fetch(`${apiUrl}/api/posts`)
    posts.value = response.data
  }

  // Get a single post (public)
  const fetchPost = async (id: string) => {
    post.value = await $fetch(`${apiUrl}/api/posts/${id}`)
  }

  // Get authenticated user's posts
  const fetchUserPosts = async () => {
    const response = await $fetch(`${apiUrl}/api/user/posts`, {
      headers: { Authorization: `Bearer ${localStorage.getItem('token')}` }
    })
    posts.value = response.data
  }

  // Get a single post of authenticated user
  const fetchUserPost = async (id: string) => {
    post.value = await $fetch(`${apiUrl}/api/user/posts/${id}`, {
      headers: { Authorization: `Bearer ${localStorage.getItem('token')}` }
    })
  }

  // Create a post
  const createPost = async (data: object) => {
    const newPost = await $fetch(`${apiUrl}/api/user/posts`, {
      method: 'POST',
      body: data,
      headers: { Authorization: `Bearer ${localStorage.getItem('token')}` }
    })
    posts.value.push(newPost)
    return newPost
  }

  // Update a post
  const updatePost = async (id: string, data: object) => {
    const updatedPost = await $fetch(`${apiUrl}/api/user/posts/${id}`, {
      method: 'PUT',
      body: data,
      headers: { Authorization: `Bearer ${localStorage.getItem('token')}` }
    })
    const index = posts.value.findIndex(p => p.id === id)
    if (index !== -1) posts.value[index] = updatedPost
    if (post.value?.id === id) post.value = updatedPost
    return updatedPost
  }

  // Delete a post
  const deletePost = async (id: string) => {
    await $fetch(`${apiUrl}/api/user/posts/${id}`, {
      method: 'DELETE',
      headers: { Authorization: `Bearer ${localStorage.getItem('token')}` }
    })
    posts.value = posts.value.filter(p => p.id !== id)
    if (post.value?.id === id) post.value = null
  }

  return { posts, post, fetchPosts, fetchPost, fetchUserPosts, fetchUserPost, createPost, updatePost, deletePost }
}