import { LocalNotifications } from '@capacitor/local-notifications'
import { ref } from 'vue'

export const useNotifications = () => {
  const hasPermission = ref(false)

  const requestPermission = async () => {
    try {
      const { display } = await LocalNotifications.requestPermissions()
      hasPermission.value = display === 'granted'
      return hasPermission.value
    } catch (error) {
      console.error('Erreur lors de la demande de permission:', error)
      return false
    }
  }

  const sendNotification = async (title: string, body: string, delayMs: number = 1000) => {
    try {
      await LocalNotifications.schedule({
        notifications: [
          {
            title,
            body,
            id: new Date().getTime(),
            schedule: { at: new Date(Date.now() + delayMs) }
          }
        ]
      })
    } catch (error) {
      console.error('Erreur lors de l\'envoi de la notification:', error)
    }
  }

  return { requestPermission, sendNotification, hasPermission }
}