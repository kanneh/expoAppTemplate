import { useState, useEffect } from "react";
import { AppDB } from "./appdb";

/**
 * A React Hook to access the singleton instance of AppDB.
 * This hook ensures that the database provider is initialized
 * and provides a stable AppDB instance across component re-renders.
 *
 * @returns {AppDB | null} The singleton AppDB instance, or null while initializing.
 */
export const useAppDb = (): AppDB | null => {
  const [dbInstance, setDbInstance] = useState<AppDB | null>(null);

  useEffect(() => {
    let mounted = true;

    // getInstance might be async now
    AppDB.getInstance().then(instance => {
      if (mounted) setDbInstance(instance);
    }).catch(err => {
      console.error("Failed to initialize AppDB:", err);
    });

    return () => {
      mounted = false;
    };
  }, []);

  return dbInstance;
};
