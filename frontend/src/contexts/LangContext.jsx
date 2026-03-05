import { createContext, useContext, useMemo, useState } from 'react';
import ru from '../i18n/ru.json';
import kz from '../i18n/kz.json';
import en from '../i18n/en.json';

const dictionaries = { ru, kz, en };
const LangContext = createContext(null);

export function LangProvider({ children }) {
  const [lang, setLang] = useState(() => localStorage.getItem('lang') || 'ru');

  const switchLang = (nextLang) => {
    const safeLang = dictionaries[nextLang] ? nextLang : 'ru';
    setLang(safeLang);
    localStorage.setItem('lang', safeLang);
  };

  const t = (key) => {
    const dict = dictionaries[lang] || dictionaries.ru;
    return dict[key] || dictionaries.ru[key] || key;
  };

  const value = useMemo(
    () => ({
      lang,
      switchLang,
      t,
      dictionaries
    }),
    [lang]
  );

  return <LangContext.Provider value={value}>{children}</LangContext.Provider>;
}

export function useLang() {
  const context = useContext(LangContext);
  if (!context) {
    throw new Error('useLang must be used within LangProvider');
  }

  return context;
}