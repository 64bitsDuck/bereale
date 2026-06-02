import { ref } from 'vue'

export const usePosts = () => {
  const posts = ref<any[]>([])
  const post = ref<any>(null)
  const currentPage = ref(1)
  const hasMore = ref(true)
  
  const { public: { APP_ENV, WEBAPI_URL, APPAPI_URL } } = useRuntimeConfig()
  const apiUrl = APP_ENV === 'mobile' ? APPAPI_URL : WEBAPI_URL

  const fetchPosts = async (reset = false) => {
    if (reset) {
      currentPage.value = 1
      posts.value = []
      hasMore.value = true
    }

    if (!hasMore.value) return

    const response: any = await $fetch(`${apiUrl}/api/posts?page=${currentPage.value}`)
    
    if (response.data && response.data.length > 0) {
      posts.value = [...posts.value, ...response.data]
      currentPage.value++
      hasMore.value = response.next_page_url !== null
    } else {
      hasMore.value = false
    }
  }

  const fetchPost = async (id: string) => {
    post.value = await $fetch(`${apiUrl}/api/posts/${id}`)
  }

  // Get authenticated user's posts
  const fetchUserPosts = async () => {
    const response: any = await $fetch(`${apiUrl}/api/user/posts`, {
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
    posts.value.unshift(newPost)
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

  return { 
    posts, 
    post, 
    hasMore, 
    fetchPosts, 
    fetchPost, 
    fetchUserPosts, 
    fetchUserPost, 
    createPost, 
    updatePost, 
    deletePost 
  }
}