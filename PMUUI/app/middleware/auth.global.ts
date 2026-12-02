export default defineNuxtRouteMiddleware((to) => {
  console.log("[auth.middleware] to.path:", to.path, "fullPath:", to.fullPath);

  if (import.meta.server) {
    return;
  }

  const publicPages = ["/", "/forgot-password", "/reset-password"];
  const normalizedPath = to.path.length > 1 ? to.path.replace(/\/+$/, "") : to.path;
  const isPublic = publicPages.includes(normalizedPath);
  console.log("[auth.middleware] isPublic:", isPublic, "normalizedPath:", normalizedPath, "publicPages:", publicPages);

  if (isPublic) {
    return;
  }

  const { accessToken } = useAuth();
  console.log("[auth.middleware] accessToken present:", !!accessToken.value);

  if (!accessToken.value) {
    console.warn("[auth.middleware] no token -> redirecting to /");
    return navigateTo("/");
  }
});
